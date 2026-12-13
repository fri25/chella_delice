<?php

namespace App\Providers;

use App\Services\Settings\Settings;
use App\Services\WhatsApp\CloudApiWhatsAppNotifier;
use App\Services\WhatsApp\LogWhatsAppNotifier;
use App\Services\WhatsApp\WhatsAppNotifier;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Settings::class);

        $this->app->bind(WhatsAppNotifier::class, fn () => match (config('shop.whatsapp.driver')) {
            'cloud_api' => new CloudApiWhatsAppNotifier(
                (string) config('shop.whatsapp.cloud_api.token'),
                (string) config('shop.whatsapp.cloud_api.phone_number_id'),
            ),
            default => new LogWhatsAppNotifier,
        });
    }

    public function boot(): void
    {
        Carbon::setLocale('fr');

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Anti-spam des formulaires publics (commande, devis, avis).
        RateLimiter::for('forms', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        // Recherche de commande par numéro + téléphone : limite les essais à l'aveugle.
        RateLimiter::for('lookup', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
    }
}
