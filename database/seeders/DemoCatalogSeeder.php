<?php

namespace Database\Seeders;

use App\Enums\ProductAvailability;
use App\Models\Category;
use App\Models\Event;
use App\Models\OptionGroup;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Catalogue fictif pour le développement. Prix indicatifs, à remplacer par la grille réelle. */
class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $cakes = Category::where('slug', 'gateaux-devenement')->firstOrFail();
        $pastries = Category::where('slug', 'viennoiseries')->firstOrFail();
        $snacks = Category::where('slug', 'snacks')->firstOrFail();
        $optionGroups = OptionGroup::pluck('id');

        $birthday = $this->product($cakes, 'Gâteau d’anniversaire personnalisé', 15000, 72, true, [
            '8 parts' => 15000, '15 parts' => 25000, '25 parts' => 40000,
        ]);
        $birthday->events()->sync(Event::whereIn('slug', ['anniversaire', 'bapteme', 'baby-shower'])->pluck('id'));
        $birthday->optionGroups()->sync($optionGroups);

        $wedding = $this->product($cakes, 'Pièce montée de mariage', 80000, 336, true, [
            '50 parts' => 80000, '100 parts' => 150000,
        ]);
        $wedding->events()->sync(Event::whereIn('slug', ['mariage', 'communion', 'confirmation'])->pluck('id'));
        $wedding->optionGroups()->sync($optionGroups);

        $this->product($pastries, 'Croissant', 300, 0, false, [], ProductAvailability::Available);
        $this->product($pastries, 'Chocolatine', 400, 0, false, [], ProductAvailability::Available);
        $this->product($snacks, 'Mini-pizzas (boîte de 10)', 3000, 24, false);
    }

    private function product(Category $category, string $name, int $price, int $leadHours, bool $custom,
        array $variants = [], ProductAvailability $availability = ProductAvailability::OnOrder): Product
    {
        $product = Product::updateOrCreate(['slug' => Str::slug($name)], [
            'category_id' => $category->id,
            'name' => $name,
            'short_description' => "{$name} préparé maison.",
            'base_price' => $price,
            'min_lead_hours' => $leadHours,
            'is_customizable' => $custom,
            'allows_inspiration_photo' => $custom,
            'is_featured' => $custom,
            'availability' => $availability,
        ]);

        foreach (array_keys($variants) as $i => $label) {
            $product->variants()->updateOrCreate(['label' => $label], ['price' => $variants[$label], 'position' => $i]);
        }

        return $product;
    }
}
