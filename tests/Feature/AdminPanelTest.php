<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\ReviewStatus;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Reviews\Pages\ListReviews;
use App\Models\BlockedDate;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\Settings\Settings;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        config(['shop.payments.provider' => 'fake']);
        $this->seed([ReferenceDataSeeder::class, DemoCatalogSeeder::class]);
        $this->admin = User::factory()->create();
    }

    private function placeOrder(): Order
    {
        $this->post(route('cart.store'), ['product_id' => Product::where('slug', 'croissant')->value('id'), 'quantity' => 3]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Ama Test', 'customer_phone' => '0100000000', 'fulfillment' => 'pickup',
            'scheduled_date' => now()->addDay()->toDateString(), 'scheduled_time' => '10:00', 'payment_mode' => 'on_pickup',
        ]);

        return Order::latest('id')->firstOrFail();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/gestion')->assertRedirect('/gestion/login');
    }

    public function test_every_admin_screen_renders(): void
    {
        $order = $this->placeOrder();
        $product = Product::firstOrFail();
        BlockedDate::create(['date' => now()->addDays(3)->toDateString(), 'reason' => 'closed']);

        $this->actingAs($this->admin);

        $urls = [
            '/gestion',
            '/gestion/orders',
            "/gestion/orders/{$order->number}",
            "/gestion/commandes/{$order->number}/imprimer",
            '/gestion/order-calendar',
            '/gestion/manage-settings',
            '/gestion/payments',
            '/gestion/quote-requests',
            '/gestion/products',
            '/gestion/products/create',
            "/gestion/products/{$product->slug}/edit",
            '/gestion/categories',
            '/gestion/events',
            '/gestion/option-groups',
            '/gestion/option-groups/1/edit',
            '/gestion/gallery-items',
            '/gestion/delivery-zones',
            '/gestion/blocked-dates',
            '/gestion/reviews',
            '/gestion/promo-codes/create',
            '/gestion/offers/create',
        ];

        foreach ($urls as $url) {
            $this->assertSame(200, $this->get($url)->status(), "Échec sur {$url}");
        }
    }

    public function test_status_can_be_advanced_from_order_page(): void
    {
        $order = $this->placeOrder();
        $this->actingAs($this->admin);

        Livewire::test(ViewOrder::class, ['record' => $order->number])
            ->callAction('status_confirmed');

        $order->refresh();
        $this->assertSame(OrderStatus::Confirmed, $order->status);
        $this->assertSame($this->admin->id, $order->statusHistory()->first()->user_id);
    }

    public function test_review_can_be_approved(): void
    {
        $review = Review::create(['customer_name' => 'Ama', 'rating' => 5, 'comment' => 'Top', 'status' => ReviewStatus::Pending]);
        $this->actingAs($this->admin);

        Livewire::test(ListReviews::class)->callTableAction('approve', $review);

        $this->assertSame(ReviewStatus::Approved, $review->refresh()->status);
        $this->assertNotNull($review->published_at);
    }

    public function test_settings_are_saved(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ManageSettings::class)
            ->fillForm(['deposit_rate' => 30, 'closed_weekdays' => [7]])
            ->call('save')
            ->assertHasNoFormErrors();

        $settings = app(Settings::class);
        $this->assertSame(30, $settings->depositRate());
        $this->assertSame([7], $settings->closedWeekdays());
    }
}
