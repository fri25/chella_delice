<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\PriceListSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceListTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([ReferenceDataSeeder::class, PriceListSeeder::class]);
    }

    public function test_price_list_page_shows_every_section_and_item(): void
    {
        $response = $this->get(route('pages.prices'))->assertOk();

        $response->assertSeeInOrder(['Gâteaux &amp; Cakes', 'Mini cakes', 'Mini fours &amp; Mignardises'], false);
        $response->assertSeeInOrder(['Gâteau d’anniversaire', 'à partir de', '6 000 FCFA']);
        $response->assertSeeInOrder(['Mini cake à l’Oreo', 'Lot de 20 pièces', '4 500 FCFA']);
        $response->assertSeeInOrder(['Pastels feuilletés au jambon fromage', '14 000 FCFA']);
        $response->assertSee('10 000 FCFA');

        foreach (PriceListSeeder::GRIDS as $items) {
            foreach ($items as [$name]) {
                $response->assertSee($name);
            }
        }
    }

    public function test_seeder_is_idempotent_and_creates_orderable_products(): void
    {
        $this->seed(PriceListSeeder::class);

        $expected = array_sum(array_map('count', PriceListSeeder::GRIDS));
        $this->assertSame($expected, Product::count());

        $croissant = Product::with('variants')->firstWhere('name', 'Croissant au jambon de dinde fromage');
        $this->assertCount(1, $croissant->variants);
        $this->assertSame('Lot de 10 pièces', $croissant->variants->first()->label);
        $this->assertSame(7000, $croissant->variants->first()->price);
        $this->get(route('products.show', $croissant))->assertOk()->assertSee('Lot de 10 pièces');

        $photoCake = Product::firstWhere('name', 'Gâteau d’anniversaire personnalisé avec photo mangeable');
        $this->assertTrue($photoCake->is_customizable && $photoCake->allows_inspiration_photo);
        $this->assertTrue($photoCake->events()->where('slug', 'anniversaire')->exists());
        $this->get(route('products.show', $photoCake))->assertOk()->assertSee('Photo d’inspiration');

        $this->assertFalse(Product::firstWhere('name', 'Bento cake au chocolat')->is_customizable);
    }

    public function test_price_list_is_linked_from_navigation_and_sitemap(): void
    {
        $this->get(route('home'))->assertSee(route('pages.prices'), false);
        $this->get(route('sitemap'))->assertSee(route('pages.prices'), false);
    }
}
