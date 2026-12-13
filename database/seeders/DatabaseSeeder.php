<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ReferenceDataSeeder::class, // catégories, occasions, zones, options : utile en production
            AdminUserSeeder::class,
            PriceListSeeder::class, // grilles tarifaires réelles (gâteaux, mini cakes, mini fours)
            PhotoSeeder::class,     // vraies photos (database/seeders/photos) : produits, catégories, réalisations
        ]);

        if (app()->isLocal()) {
            $this->call(DemoCatalogSeeder::class); // produits fictifs en attendant le catalogue réel
        }
    }
}
