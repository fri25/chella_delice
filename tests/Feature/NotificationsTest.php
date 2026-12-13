<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Notifications\NewOrderForAdmin;
use App\Notifications\NewQuoteForAdmin;
use App\Notifications\OrderReceivedForCustomer;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ReferenceDataSeeder::class, DemoCatalogSeeder::class]);
        Notification::fake();
    }

    public function test_new_order_notifies_shop_and_customer(): void
    {
        $admin = User::factory()->create();
        Log::spy();

        $this->post(route('cart.store'), ['product_id' => Product::where('slug', 'croissant')->value('id'), 'quantity' => 2]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Ama', 'customer_phone' => '0100000000', 'customer_email' => 'ama@example.test',
            'fulfillment' => 'pickup', 'scheduled_date' => now()->addDay()->toDateString(), 'scheduled_time' => '10:00',
            'payment_mode' => 'on_pickup',
        ]);

        Notification::assertSentTo($admin, NewOrderForAdmin::class);
        Notification::assertSentTo(new AnonymousNotifiable, OrderReceivedForCustomer::class,
            fn ($n, $channels, $notifiable) => array_key_exists('ama@example.test', $notifiable->routes['mail']));
        Log::shouldHaveReceived('info')->withArgs(fn ($msg) => str_contains($msg, '[WhatsApp →') && str_contains($msg, 'Nouvelle commande'));
    }

    public function test_quote_request_notifies_shop(): void
    {
        $admin = User::factory()->create();

        $this->post(route('quotes.store'), ['name' => 'Église', 'phone' => '0100000000', 'message' => 'Petits fours pour 80.']);

        Notification::assertSentTo($admin, NewQuoteForAdmin::class);
    }
}
