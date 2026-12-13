<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Option;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['shop.payments.provider' => 'fake']);
        $this->seed([ReferenceDataSeeder::class, DemoCatalogSeeder::class]);
    }

    public function test_public_pages_render(): void
    {
        $cake = Product::where('slug', 'gateau-danniversaire-personnalise')->firstOrFail();

        $this->get('/')->assertOk()->assertSee('Gâteau d’anniversaire personnalisé');
        $this->get('/catalogue?occasion=mariage')->assertOk()->assertSee('Pièce montée')->assertDontSee('Croissant');
        $this->get(route('products.show', $cake))->assertOk()->assertSee('Parfum');
        $this->get('/sitemap.xml')->assertOk();
    }

    public function test_required_option_is_enforced(): void
    {
        $cake = Product::where('slug', 'gateau-danniversaire-personnalise')->firstOrFail();

        $this->post(route('cart.store'), ['product_id' => $cake->id, 'variant_id' => $cake->variants->first()->id, 'quantity' => 1])
            ->assertSessionHasErrors('options');
    }

    public function test_small_order_paid_on_pickup_is_received_immediately(): void
    {
        $croissant = Product::where('slug', 'croissant')->firstOrFail();

        $this->post(route('cart.store'), ['product_id' => $croissant->id, 'quantity' => 6])->assertRedirect(route('cart.show'));

        $this->post(route('checkout.store'), $this->customer([
            'fulfillment' => 'pickup',
            'scheduled_date' => now()->addDay()->toDateString(),
            'payment_mode' => 'on_pickup',
        ]))->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(OrderStatus::Received, $order->status);
        $this->assertSame(1800, $order->total);
        $this->get(route('orders.confirmation', $order))->assertOk();
    }

    public function test_custom_cake_requires_deposit_and_payment_confirms_order(): void
    {
        $cake = Product::where('slug', 'gateau-danniversaire-personnalise')->firstOrFail();
        $chocolate = Option::where('label', 'Chocolat')->firstOrFail();
        $variant = $cake->variants()->where('label', '15 parts')->firstOrFail(); // 25 000

        $this->post(route('cart.store'), [
            'product_id' => $cake->id, 'variant_id' => $variant->id, 'quantity' => 1,
            'options' => [$chocolate->option_group_id => $chocolate->id], 'message' => 'Joyeux anniversaire Ama',
        ])->assertRedirect(route('cart.show'));

        $base = $this->customer([
            'fulfillment' => 'delivery',
            'delivery_zone_id' => 2, // Abomey-Calavi : 1 500
            'delivery_address' => 'Près du marché',
            'scheduled_date' => now()->addDays(5)->toDateString(),
        ]);

        // « Payer au retrait » refusé pour un gâteau sur mesure.
        $this->post(route('checkout.store'), [...$base, 'payment_mode' => 'on_pickup'])
            ->assertSessionHasErrors('checkout');

        // Date trop proche (délai minimum de 72 h) refusée.
        $this->post(route('checkout.store'), [...$base, 'payment_mode' => 'deposit_online', 'scheduled_date' => now()->addDay()->toDateString()])
            ->assertSessionHasErrors('checkout');

        $this->post(route('checkout.store'), [...$base, 'payment_mode' => 'deposit_online'])->assertRedirect();

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(OrderStatus::PendingPayment, $order->status);
        $this->assertSame(26500, $order->total);
        $this->assertSame(13300, $order->deposit_amount); // 50 % arrondi à la centaine supérieure
        $this->assertSame('Joyeux anniversaire Ama', $order->items->first()->customization['message']);

        // Paiement simulé → retour client → commande reçue.
        $this->get(route('payments.start', $order))->assertRedirect();
        $this->get(route('payments.return', $order).'?reference=FAKE-1')->assertRedirect(route('orders.confirmation', $order));

        $order->refresh();
        $this->assertSame(OrderStatus::Received, $order->status);
        $this->assertSame(PaymentStatus::DepositPaid, $order->payment_status);
        $this->assertSame(13300, $order->amount_paid);
    }

    public function test_tracking_requires_the_secret_token(): void
    {
        $this->test_small_order_paid_on_pickup_is_received_immediately();
        $order = Order::firstOrFail();

        $this->get(route('orders.track', $order))->assertNotFound();
        $this->get(route('orders.track', [$order, 't' => $order->tracking_token]))->assertOk();
    }

    private function customer(array $overrides): array
    {
        return [
            'customer_name' => 'Ama Test',
            'customer_phone' => '+229 01 00 00 00 00',
            'scheduled_time' => '10:00',
            ...$overrides,
        ];
    }
}
