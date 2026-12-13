<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Compte administrateur initial. En production, créez plutôt le compte avec
 * `php artisan make:filament-user` et un mot de passe fort.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@chella.test');

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        User::create(['name' => 'Administratrice', 'email' => $email, 'password' => $password]);

        $this->command?->info("Compte admin : {$email} / {$password}");
    }
}
