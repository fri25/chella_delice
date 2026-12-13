<?php

namespace App\Services\Payments\Gateways;

use App\Models\Payment;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\PaymentIntent;
use App\Services\Payments\PaymentResult;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * KkiaPay (alternative) — https://docs.kkiapay.me
 * Widget de paiement côté client, puis vérification serveur de la transaction (fetch).
 */
class KkiaPayGateway implements PaymentGateway
{
    public function __construct(private array $config) {}

    public function initiate(Payment $payment, string $returnUrl): PaymentIntent
    {
        throw new RuntimeException('KkiaPayGateway::initiate() à implémenter.');
    }

    public function parseWebhook(Request $request): ?PaymentResult
    {
        throw new RuntimeException('KkiaPayGateway::parseWebhook() à implémenter.');
    }

    public function fetch(string $reference): PaymentResult
    {
        throw new RuntimeException('KkiaPayGateway::fetch() à implémenter.');
    }
}
