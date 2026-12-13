<?php

namespace Database\Seeders;

use App\Enums\OptionSelection;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Event;
use App\Models\OptionGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Données de référence issues du cahier des charges. Frais de livraison à confirmer par la cliente. */
class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Gâteaux d’événement',
            'Viennoiseries',
            'Snacks',
            'Petits fours et mignardises',
            'Traiteur',
            'Mini cakes',
        ] as $i => $name) {
            Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'position' => $i]);
        }

        foreach (['Anniversaire', 'Mariage', 'Baptême', 'Communion', 'Confirmation', 'Baby shower'] as $i => $name) {
            Event::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'position' => $i]);
        }

        foreach (['Akassato' => 1000, 'Abomey-Calavi' => 1500, 'Cotonou' => 2500] as $name => $fee) {
            DeliveryZone::updateOrCreate(['name' => $name], ['fee' => $fee]);
        }

        $flavours = OptionGroup::updateOrCreate(['name' => 'Parfum'], ['selection' => OptionSelection::Single, 'is_required' => true]);
        foreach (['Vanille' => 0, 'Chocolat' => 0, 'Fraise' => 0, 'Red velvet' => 2000] as $label => $delta) {
            $flavours->options()->updateOrCreate(['label' => $label], ['price_delta' => $delta]);
        }

        $fillings = OptionGroup::updateOrCreate(['name' => 'Garniture'], ['selection' => OptionSelection::Single]);
        foreach (['Crème au beurre' => 0, 'Ganache chocolat' => 1500, 'Fruits frais' => 2000] as $label => $delta) {
            $fillings->options()->updateOrCreate(['label' => $label], ['price_delta' => $delta]);
        }
    }
}
