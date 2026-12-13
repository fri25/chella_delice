<?php

namespace Tests\Feature;

use App\Enums\ReviewStatus;
use App\Models\BlockedDate;
use App\Models\Order;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Models\Review;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAndFormsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['shop.payments.provider' => 'fake']);
        $this->seed([ReferenceDataSeeder::class, DemoCatalogSeeder::class]);
    }

    private function addCroissants(int $qty = 4): void
    {
        $this->post(route('cart.store'), ['product_id' => Product::where('slug', 'croissant')->value('id'), 'quantity' => $qty]);
    }

    private function checkoutData(array $overrides = []): array
    {
        return [
            'customer_name' => 'Koffi Test',
            'customer_phone' => '0100000000',
            'fulfillment' => 'pickup',
            'scheduled_date' => now()->addDays(2)->toDateString(),
            'scheduled_time' => '09:30',
            'payment_mode' => 'on_pickup',
            ...$overrides,
        ];
    }

    public function test_static_pages_render(): void
    {
        foreach (['/realisations', '/devis', '/avis', '/contact', '/a-propos', '/mentions-legales', '/confidentialite', '/suivi', '/panier'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_cart_and_checkout_pages(): void
    {
        $this->get(route('checkout.create'))->assertRedirect(route('cart.show'));

        $this->addCroissants();
        $this->get(route('cart.show'))->assertOk()->assertSee('Croissant')->assertSee('1 200 FCFA');
        $this->get(route('checkout.create'))->assertOk()->assertSee('Payer au retrait');
    }

    public function test_review_step_shows_summary_without_creating_order(): void
    {
        $this->addCroissants();

        $this->post(route('checkout.review'), $this->checkoutData())
            ->assertOk()
            ->assertSee('Vérifiez votre commande')
            ->assertSee('Valider ma commande');

        $this->assertSame(0, Order::count());
    }

    public function test_blocked_date_and_out_of_hours_slot_are_refused(): void
    {
        $this->addCroissants();
        BlockedDate::create(['date' => now()->addDays(2)->toDateString(), 'reason' => 'closed']);

        $this->post(route('checkout.review'), $this->checkoutData())->assertSessionHasErrors('checkout');
        $this->post(route('checkout.review'), $this->checkoutData(['scheduled_date' => now()->addDays(3)->toDateString(), 'scheduled_time' => '23:00']))
            ->assertSessionHasErrors('checkout');
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->addCroissants();

        $this->post(route('checkout.store'), $this->checkoutData(['website' => 'spam']))->assertSessionHasErrors('website');
        $this->assertSame(0, Order::count());
    }

    public function test_quote_request_is_saved(): void
    {
        $this->post(route('quotes.store'), [
            'name' => 'Église Saint-Jean', 'phone' => '0100000000', 'guests' => 120, 'message' => 'Petits fours pour 120 personnes.',
        ])->assertSessionHasNoErrors();

        $this->assertSame(120, QuoteRequest::firstOrFail()->guests);
    }

    public function test_review_waits_for_moderation(): void
    {
        $this->post(route('reviews.store'), ['customer_name' => 'Ama', 'rating' => 5, 'comment' => 'Délicieux !'])->assertSessionHasNoErrors();

        $this->assertSame(ReviewStatus::Pending, Review::firstOrFail()->status);
        $this->get('/avis')->assertDontSee('Délicieux !');
    }

    public function test_lookup_finds_order_by_number_and_phone(): void
    {
        $this->addCroissants();
        $this->post(route('checkout.store'), $this->checkoutData());
        $order = Order::firstOrFail();

        $this->get(route('orders.lookup', ['numero' => strtolower($order->number), 'telephone' => '01 00 00 00 00']))
            ->assertRedirect(route('orders.track', [$order, 't' => $order->tracking_token]));
        $this->get(route('orders.lookup', ['numero' => $order->number, 'telephone' => '0199999999']))
            ->assertRedirect(route('orders.lookup'))->assertSessionHasErrors('numero');
    }
}
