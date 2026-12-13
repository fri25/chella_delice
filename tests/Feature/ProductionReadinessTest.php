<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\QuoteRequest;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_page_shows_french_404(): void
    {
        $this->get('/cette-page-n-existe-pas')
            ->assertNotFound()
            ->assertSee('cette page n’existe pas', false)
            ->assertSee('wa.me/', false);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_analytics_script_only_when_configured(): void
    {
        $this->get(route('home'))->assertDontSee('plausible.io', false);

        config(['services.analytics' => ['enabled' => true, 'provider' => 'plausible', 'id' => 'chella.bj']]);

        $this->get(route('home'))->assertSee('data-domain="chella.bj"', false);
    }

    public function test_purge_anonymizes_old_finished_orders_only(): void
    {
        $this->seed([ReferenceDataSeeder::class, DemoCatalogSeeder::class]);
        Notification::fake();
        Storage::fake('local');

        $photo = UploadedFile::fake()->image('idee.jpg')->store('inspirations', 'local');
        $old = $this->makeOrder(OrderStatus::Delivered, now()->subMonths(30), $photo);
        $oldPending = $this->makeOrder(OrderStatus::Received, now()->subMonths(30));
        $recent = $this->makeOrder(OrderStatus::Delivered, now()->subMonth());

        QuoteRequest::create(['name' => 'Ancien', 'phone' => '0100000000', 'message' => 'x'])
            ->forceFill(['created_at' => now()->subMonths(30)])->save();
        QuoteRequest::create(['name' => 'Récent', 'phone' => '0100000000', 'message' => 'x']);

        $this->artisan('privacy:purge')->assertSuccessful();

        $old->refresh();
        $this->assertSame('Client anonymisé', $old->customer_name);
        $this->assertSame('', $old->customer_phone);
        $this->assertNull($old->customer_email);
        $this->assertNotNull($old->anonymized_at);
        $this->assertSame(5000, $old->total, 'Les montants restent pour les statistiques.');
        $this->assertNull($old->items->first()->inspiration_photo);
        $this->assertArrayNotHasKey('message', $old->items->first()->customization);
        Storage::disk('local')->assertMissing($photo);

        $this->assertSame('Ama', $oldPending->refresh()->customer_name, 'Une commande non terminée n’est jamais anonymisée.');
        $this->assertSame('Ama', $recent->refresh()->customer_name);
        $this->assertSame(['Récent'], QuoteRequest::pluck('name')->all());
    }

    private function makeOrder(OrderStatus $status, $scheduledAt, ?string $photo = null): Order
    {
        $order = Order::create([
            'number' => 'CHD-T-'.fake()->unique()->numberBetween(1, 99999),
            'tracking_token' => fake()->unique()->sha256(),
            'customer_name' => 'Ama', 'customer_phone' => '0100000000', 'customer_email' => 'ama@example.test',
            'fulfillment' => 'pickup', 'scheduled_at' => $scheduledAt,
            'subtotal' => 5000, 'total' => 5000, 'payment_mode' => 'on_pickup', 'status' => $status,
        ]);

        $order->items()->create([
            'product_id' => Product::value('id'), 'product_name' => 'Gâteau', 'unit_price' => 5000, 'quantity' => 1,
            'line_total' => 5000, 'customization' => ['options' => [], 'message' => 'Joyeux anniversaire Ama', 'theme' => null],
            'inspiration_photo' => $photo,
        ]);

        return $order;
    }
}
