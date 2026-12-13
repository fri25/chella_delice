<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\Orders\OrderService;
use App\Services\Settings\Settings;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
| Hébergement mutualisé : un seul cron, chaque minute :
|   * * * * * cd /chemin/du/site && php artisan schedule:run >> /dev/null 2>&1
*/

// Annule les commandes dont l'acompte n'a jamais été payé.
Artisan::command('orders:expire-unpaid', function (OrderService $orders, Settings $settings) {
    $expired = Order::where('status', OrderStatus::PendingPayment)
        ->where('created_at', '<', now()->subHours((int) $settings->get('unpaid_expiry_hours')))
        ->get();

    $expired->each(fn (Order $order) => $orders->transition($order, OrderStatus::Cancelled, note: 'Acompte non payé (annulation automatique)'));

    $this->info("{$expired->count()} commande(s) annulée(s).");
})->purpose('Annule les commandes non payées après le délai configuré');

Schedule::command('orders:expire-unpaid')->hourly();

// Anonymise les données clients au-delà de la durée de conservation (voir PurgePersonalData).
Schedule::command('privacy:purge')->monthlyOn(1, '03:00');

// Sauvegarde quotidienne (base + photos) puis nettoyage des anciennes et contrôle de santé.
Schedule::command('backup:clean')->dailyAt('01:30');
Schedule::command('backup:run')->dailyAt('02:00');
Schedule::command('backup:monitor')->dailyAt('08:00');

// Traite la file d'attente (notifications) sans démon permanent.
Schedule::command('queue:work --stop-when-empty --max-time=55')->everyMinute()->withoutOverlapping();
