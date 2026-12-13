<?php

namespace App\Services\Payments\Gateways;

use App\Enums\TransactionStatus;
use App\Models\Payment;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\PaymentIntent;
use App\Services\Payments\PaymentResult;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * FedaPay (Mobile Money MTN / Moov, Bénin) — appels HTTP directs, sans SDK.
 *
 * Vérifié dans le SDK officiel fedapay/fedapay-php :
 *  - bases https://sandbox-api.fedapay.com / https://api.fedapay.com, préfixe /v1, en-tête « Authorization: Bearer <clé secrète> » ;
 *  - POST /v1/transactions, POST /v1/transactions/{id}/token (champ « token »), GET /v1/transactions/{id} ;
 *  - statuts payés : approved, transferred, refunded, approved_partially_refunded, transferred_partially_refunded ;
 *  - signature webhook « t=<horodatage>,s=<hmac> », HMAC-SHA256 de « <t>.<corps brut> », tolérance 300 s.
 *
 * À CONFIRMER en sandbox (non documenté dans le SDK) : nom exact des champs du corps de création,
 * clé d'enveloppe de la réponse, présence de « url » dans la réponse token, nom de l'en-tête webhook
 * (configurable : FEDAPAY_WEBHOOK_HEADER). Par prudence, le webhook ne sert que de signal :
 * la transaction est toujours relue via l'API avant d'être appliquée.
 */
class FedaPayGateway implements PaymentGateway
{
    private const PAID = ['approved', 'transferred', 'refunded', 'approved_partially_refunded', 'transferred_partially_refunded'];

    private const TOLERANCE_SECONDS = 300;

    public function __construct(private array $config) {}

    public function initiate(Payment $payment, string $returnUrl): PaymentIntent
    {
        $order = $payment->order;
        [$firstname, $lastname] = $this->splitName($order->customer_name);

        $created = $this->client()->post('/transactions', array_filter([
            'description' => "Commande {$order->number} — ".config('shop.name'),
            'amount' => $payment->amount,
            'currency' => ['iso' => 'XOF'],
            'callback_url' => $returnUrl,
            'customer' => array_filter([
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $order->customer_email,
                'phone_number' => ['number' => $this->localPhone($order->customer_phone), 'country' => 'bj'],
            ]),
        ]))->throw()->json();

        $transaction = $this->unwrap($created);
        $id = (string) ($transaction['id'] ?? throw new RuntimeException('FedaPay : identifiant de transaction absent de la réponse.'));

        $token = $this->client()->post("/transactions/{$id}/token")->throw()->json();
        $url = $token['url'] ?? (isset($token['token']) ? $this->checkoutBase().$token['token'] : null);

        if (! $url) {
            throw new RuntimeException('FedaPay : lien de paiement absent de la réponse.');
        }

        return new PaymentIntent($id, $url, ['transaction' => $transaction]);
    }

    public function parseWebhook(Request $request): ?PaymentResult
    {
        $secret = (string) ($this->config['webhook_secret'] ?? '');
        $header = (string) $request->header($this->config['webhook_header'] ?? 'X-FEDAPAY-SIGNATURE');

        if ($secret === '' || ! $this->signatureIsValid($request->getContent(), $header, $secret)) {
            Log::warning('Webhook FedaPay rejeté : signature invalide ou secret absent.');
            abort(400, 'Signature invalide');
        }

        $payload = $request->json()->all();
        $entity = $payload['entity'] ?? $payload['data']['object'] ?? $payload['object'] ?? [];
        $id = is_array($entity) ? ($entity['id'] ?? null) : ($payload['object_id'] ?? null);

        // Le webhook est un signal : l'état réel est relu via l'API.
        return $id ? $this->fetch((string) $id) : null;
    }

    public function fetch(string $reference): PaymentResult
    {
        $transaction = $this->unwrap($this->client()->get("/transactions/{$reference}")->throw()->json());
        $status = (string) ($transaction['status'] ?? 'pending');

        return new PaymentResult(
            reference: $reference,
            status: match (true) {
                in_array($status, self::PAID, true) => TransactionStatus::Approved,
                $status === 'declined' => TransactionStatus::Declined,
                in_array($status, ['canceled', 'cancelled', 'expired'], true) => TransactionStatus::Cancelled,
                default => TransactionStatus::Pending,
            },
            amount: (int) ($transaction['amount'] ?? 0),
            method: $transaction['mode'] ?? null,
            raw: $transaction,
        );
    }

    /** Vérification « t=<ts>,s=<hmac> » : HMAC-SHA256 de « <ts>.<corps> », tolérance 300 s. */
    public function signatureIsValid(string $payload, string $header, string $secret): bool
    {
        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $header) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);
            if ($key === 't' && is_numeric($value)) {
                $timestamp = (int) $value;
            } elseif ($key === 's' && $value) {
                $signatures[] = $value;
            }
        }

        if ($timestamp === null || $signatures === [] || abs(time() - $timestamp) > self::TOLERANCE_SECONDS) {
            return false;
        }

        $expected = hash_hmac('sha256', "{$timestamp}.{$payload}", $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl($this->apiBase().'/v1')
            ->withToken((string) $this->config['secret_key'])
            ->withHeaders(['X-FedaPay-Api-Version' => 'v1'])
            ->acceptJson()
            ->timeout(20)
            ->retry(2, 500, throw: false);
    }

    private function isLive(): bool
    {
        return in_array($this->config['environment'] ?? 'sandbox', ['live', 'production'], true);
    }

    private function apiBase(): string
    {
        return $this->isLive() ? 'https://api.fedapay.com' : 'https://sandbox-api.fedapay.com';
    }

    /** Repli si la réponse token ne contient pas d'URL (à confirmer en sandbox). */
    private function checkoutBase(): string
    {
        return $this->isLive() ? 'https://process.fedapay.com/' : 'https://sandbox-process.fedapay.com/';
    }

    /** La transaction peut être renvoyée sous « transaction » ou « v1/transaction ». */
    private function unwrap(?array $json): array
    {
        return $json['transaction'] ?? $json['v1/transaction'] ?? $json ?? [];
    }

    /** @return array{string, string} */
    private function splitName(string $name): array
    {
        $name = trim($name);

        return [Str::before($name, ' ') ?: $name, Str::after($name, ' ') !== $name ? Str::after($name, ' ') : $name];
    }

    /** Numéro local à 10 chiffres (format béninois 01 XX XX XX XX), sans indicatif 229. */
    private function localPhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        return str_starts_with($digits, '229') && strlen($digits) > 10 ? substr($digits, 3) : $digits;
    }
}
