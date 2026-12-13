<?php

namespace Tests\Feature;

use App\Enums\ReviewStatus;
use App\Filament\Resources\Reviews\Pages\CreateReview;
use App\Filament\Resources\Reviews\Pages\ListReviews;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/** La pâtissière ajoute des retours clients (texte et/ou photo) depuis le back-office. */
class ReviewTestimonialsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    public function test_photo_only_testimonial_is_published_immediately(): void
    {
        Livewire::test(CreateReview::class)
            ->fillForm([
                'customer_name' => 'Ama',
                'source' => 'WhatsApp',
                'photo' => UploadedFile::fake()->image('capture.jpg', 600, 1200),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $review = Review::sole();
        $this->assertSame(ReviewStatus::Approved, $review->status);
        $this->assertNull($review->rating);
        $this->assertNotNull($review->published_at);
        $this->assertStringEndsWith('.webp', $review->photo);
        Storage::disk('public')->assertExists($review->photo);

        $this->get(route('reviews.index'))->assertOk()
            ->assertSee('Retour de Ama')
            ->assertSee('via WhatsApp');
        $this->get(route('home'))->assertOk()->assertSee('Retour de Ama');
    }

    public function test_text_only_testimonial_is_accepted(): void
    {
        Livewire::test(CreateReview::class)
            ->fillForm(['customer_name' => 'Koffi', 'rating' => 5, 'comment' => 'Gâteau magnifique et délicieux !'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->get(route('reviews.index'))->assertSee('Gâteau magnifique et délicieux !');
    }

    public function test_testimonial_needs_a_message_or_a_photo(): void
    {
        Livewire::test(CreateReview::class)
            ->fillForm(['customer_name' => 'Ama'])
            ->call('create')
            ->assertHasFormErrors(['comment' => 'required_without', 'photo' => 'required_without']);

        $this->assertSame(0, Review::count());
    }

    public function test_reviews_without_rating_do_not_lower_the_average(): void
    {
        Review::create(['customer_name' => 'A', 'rating' => 4, 'comment' => 'Bon', 'status' => ReviewStatus::Approved]);
        Review::create(['customer_name' => 'B', 'comment' => 'Merci !', 'status' => ReviewStatus::Approved]);

        $this->get(route('reviews.index'))->assertOk()->assertSee('4,0/5');
    }

    public function test_list_opens_on_pending_reviews_when_some_await_moderation(): void
    {
        $published = Review::create(['customer_name' => 'Publiée', 'rating' => 5, 'status' => ReviewStatus::Approved]);
        $pending = Review::create(['customer_name' => 'En attente', 'rating' => 5, 'status' => ReviewStatus::Pending]);

        Livewire::test(ListReviews::class)
            ->assertCanSeeTableRecords([$pending])
            ->assertCanNotSeeTableRecords([$published]);
    }
}
