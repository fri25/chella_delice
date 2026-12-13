<?php

namespace Database\Seeders;

use App\Enums\ProductAvailability;
use App\Models\Category;
use App\Models\Event;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Grilles tarifaires réelles de la boutique (flyers « Gâteaux & Cakes » et « Mini fours & Mignardises »).
 * Un article vendu par lot reçoit une variante unique (« Lot de 20 pièces ») pour que le lot
 * apparaisse sur la fiche produit, le panier et la commande.
 * Un article « personnalisable » propose texte, thème et photo (photo mangeable) et exige un acompte.
 */
class PriceListSeeder extends Seeder
{
    /**
     * Par slug de catégorie : [nom, pièces par lot ou null, prix FCFA, personnalisable, occasions, description].
     *
     * @var array<string, list<array{0: string, 1: ?int, 2: int, 3?: bool, 4?: list<string>, 5?: string}>>
     */
    public const GRIDS = [
        'gateaux-devenement' => [
            ['Gâteau d’anniversaire', null, 6000, true, ['anniversaire', 'bapteme', 'baby-shower']],
            ['Gâteau d’anniversaire au chocolat', null, 7000, true, ['anniversaire', 'bapteme', 'baby-shower']],
            ['Gâteau d’anniversaire personnalisé avec photo mangeable', null, 8000, true, ['anniversaire', 'bapteme', 'baby-shower'], 'Votre photo imprimée sur le gâteau : ajoutez-la à la commande.'],
            ['Pièce montée / Gâteau de mariage', null, 20000, true, ['mariage', 'communion', 'confirmation']],
            ['Mini gâteau (Bento cake)', null, 3000, false, ['anniversaire']],
            ['Bento cake au chocolat', null, 3500, false, ['anniversaire']],
            ['Bento cake personnalisé avec photo mangeable', null, 5000, true, ['anniversaire'], 'Votre photo imprimée sur le bento : ajoutez-la à la commande.'],
            ['Brownies au chocolat', null, 5000, false, [], 'Brownies bien fondants, moelleux au chocolat.'],
        ],
        'mini-cakes' => [
            ['Mini cake marbré', 20, 4000],
            ['Mini cake nature', 20, 3000],
            ['Mini cake à l’Oreo', 20, 4500],
        ],
        'petits-fours-et-mignardises' => [
            ['Croissant nature', 20, 5000],
            ['Croissant au jambon de dinde fromage', 10, 7000],
            ['Chocolatine', 20, 6000],
            ['Friand à la viande hachée', 20, 6000],
            ['Friand au poisson', 20, 5000],
            ['Roulé aux saucisses', 20, 5000],
            ['Palmiers feuilletés caramélisés', 20, 4000],
            ['Mini pizza à la viande hachée fromage', 20, 6000],
            ['Mini pizza au poisson fromage', 20, 5000],
            ['Mini pizza au supplément fromage', 20, 5000],
            ['Pain aux raisins ou escargots', 20, 8000],
            ['Pastels feuilletés au poisson', 20, 5000],
            ['Pastels feuilletés au jambon fromage', 20, 14000],
            ['Pastels feuilletés à la viande hachée', 20, 6000],
        ],
    ];

    public function run(): void
    {
        foreach (self::GRIDS as $categorySlug => $items) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();

            foreach ($items as $position => $item) {
                $this->upsert($category, $position, ...$item);
            }
        }
    }

    /** @param list<string> $events */
    private function upsert(Category $category, int $position, string $name, ?int $pieces, int $price,
        bool $customizable = false, array $events = [], ?string $description = null): void
    {
        $slug = Str::slug($pieces ? "{$name} {$pieces} pieces" : "{$name} tarif");

        $product = Product::updateOrCreate(['slug' => $slug], [
            'category_id' => $category->id,
            'name' => $name,
            'short_description' => $description ?? ($pieces ? "Lot de {$pieces} pièces, préparé maison." : "{$name}, préparé maison."),
            'base_price' => $price,
            'min_lead_hours' => 24,
            'is_customizable' => $customizable,
            'allows_inspiration_photo' => $customizable,
            'availability' => ProductAvailability::OnOrder,
            'is_visible' => true,
            'position' => $position,
        ]);

        if ($pieces) {
            $product->variants()->updateOrCreate(['position' => 0], ['label' => "Lot de {$pieces} pièces", 'price' => $price]);
        }

        if ($events) {
            $product->events()->syncWithoutDetaching(Event::whereIn('slug', $events)->pluck('id'));
        }
    }
}
