<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\TransactionStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Intégration FedaPay avec réponses HTTP simulées (aucun appel réseau réel). */
class FedaPayGatewayTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'whsec_test';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'shop.payments.provider' => 'fedapay',
            'shop.payments.fedapay.secret_key' => 'sk_sandbox_test',
            'shop.payments.fedapay.webhook_secret' => self::SECRET,
            'shop.payments.fedapay.environment' => 'sandbox',
        ]);
        $this->seed([ReferenceDataSeeder::class, DemoCatalogSeeder::class]);
    }

    private function fakeFedaPay(string $status = 'approved', int $amount = 7500): void
    {
        Http::fake([
            'sandbox-api.fedapay.com/v1/transactions/4242/token' => Http::response(['token' => 'tok_abc', 'url' => 'https://sandbox-process.fedapay.com/tok_abc']),
            'sandbox-api.fedapay.com/v1/transactions/4242' => Http::response(['v1/transaction' => ['id' => 4242, 'status' => $status, 'amount' => $amount, 'mode' => 'mtn_open']]),
            'sandbox-api.fedapay.com/v1/transactions' => Http::response(['v1/transaction' => ['id' => 4242, 'status' => 'pending']]),
        ]);
    }

    /** Commande de 15 000 F (gâteau 8 parts, parfum vanille) en acompte : 7 500 F. */
    private function placeCakeOrder(): Order
    {
        $cake = Product::where('slug', 'gateau-danniversaire-personnalise')->firstOrFail();
        $flavour = $cake->optionGroups()->where('name', 'Parfum')->firstOrFail()->options()->where('label', 'Vanille')->firstOrFail();

        $this->post(route('cart.store'), [
            'product_id' => $cake->id, 'variant_id' => $cake->variants()->where('label', '8 parts')->value('id'),
            'quantity' => 1, 'options' => [$flavour->option_group_id => $flavour->id],
        ]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Ama Kossou', 'customer_phone' => '+229 01 97 00 00 00', 'fulfillment' => 'pickup',
            'scheduled_date' => now()->addDays(5)->toDateString(), 'scheduled_time' => '11:00', 'payment_mode' => 'deposit_online',
        ]);

        return Order::firstOrFail();
    }

    private function signedWebhook(array $payload, ?string $secret = null): TestResponse
    {
        $body = json_encode($payload);
        $t = time();
        $sig = hash_hmac('sha256', "{$t}.{$body}", $secret ?? self::SECRET);

        return $this->call('POST', route('webhooks.payment', 'fedapay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_FEDAPAY_SIGNATURE' => "t={$t},s={$sig}",
        ], $body);
    }

    public function test_checkout_redirects_to_fedapay_payment_page(): void
    {
        $this->fakeFedaPay();
        $order = $this->placeCakeOrder();

        $this->get(route('payments.start', $order))->assertRedirect('https://sandbox-process.fedapay.com/tok_abc');

        $payment = Payment::firstOrFail();
        $this->assertSame('4242', $payment->provider_reference);
        $this->assertSame(7500, $payment->amount);

        Http::assertSent(fn (Request $r) => $r->url() === 'https://sandbox-api.fedapay.com/v1/transactions'
            && $r['amount'] === 7500
            && $r['currency'] === ['iso' => 'XOF']
            && $r['customer']['phone_number'] === ['number' => '0197000000', 'country' => 'bj']
            && $r->hasHeader('Authorization', 'Bearer sk_sandbox_test'));
    }

    public function test_signed_webhook_confirms_the_order_after_rereading_the_api(): void
    {
        $this->fakeFedaPay('approved');
        $order = $this->placeCakeOrder();
        $this->get(route('payments.start', $order));

        $this->signedWebhook(['name' => 'transaction.approved', 'entity' => ['id' => 4242]])->assertNoContent();

        $order->refresh();
        $this->assertSame(OrderStatus::Received, $order->status);
        $this->assertSame(PaymentStatus::DepositPaid, $order->payment_status);
        $this->assertSame(7500, $order->amount_paid);

        // Rejeu du même webhook : aucun double encaissement.
        $this->signedWebhook(['name' => 'transaction.approved', 'entity' => ['id' => 4242]])->assertNoContent();
        $this->assertSame(7500, $order->refresh()->amount_paid);
    }

    public function test_webhook_with_bad_signature_is_rejected(): void
    {
        $this->fakeFedaPay();
        $order = $this->placeCakeOrder();
        $this->get(route('payments.start', $order));

        $this->signedWebhook(['entity' => ['id' => 4242]], secret: 'wrong')->assertStatus(400);
        $this->assertSame(OrderStatus::PendingPayment, $order->refresh()->status);
    }

    public function test_declined_payment_leaves_order_pending(): void
    {
        $this->fakeFedaPay('declined');
        $order = $this->placeCakeOrder();
        $this->get(route('payments.start', $order));

        $this->get(route('payments.return', $order))->assertRedirect(route('orders.confirmation', $order));

        $this->assertSame(OrderStatus::PendingPayment, $order->refresh()->status);
        $this->assertSame(TransactionStatus::Declined, Payment::firstOrFail()->status);
        $this->get(route('orders.confirmation', $order))->assertSee('Paiement non finalisé');
    }

    public function test_provider_outage_shows_a_friendly_message(): void
    {
        Http::fake(['*' => Http::response('erreur', 500)]);
        $order = $this->placeCakeOrder();

        $this->get(route('payments.start', $order))
            ->assertRedirect(route('orders.confirmation', $order))
            ->assertSessionHas('status');
    }
}
