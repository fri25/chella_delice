<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\TransactionStatus;
use App\Models\Order;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Commandes du jour et de la semaine, chiffre d'affaires, acomptes reçus. */
class ShopStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $valid = fn () => Order::whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::PendingPayment]);
        $fcfa = fn (int $n) => number_format($n, 0, ',', ' ').' F';

        $today = $valid()->whereDate('scheduled_at', today())->count();
        $week = $valid()->whereBetween('scheduled_at', [today(), today()->addDays(6)->endOfDay()])->count();
        $toConfirm = Order::where('status', OrderStatus::Received)->count();
        $revenue = (int) $valid()->whereBetween('created_at', [now()->startOfMonth(), now()])->sum('total');
        $lastMonth = (int) $valid()->whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()])->sum('total');
        $deposits = (int) Payment::where('status', TransactionStatus::Approved)->whereBetween('paid_at', [now()->startOfMonth(), now()])->sum('amount');

        // Courbe des 14 derniers jours (nombre de commandes reçues).
        $trend = collect(range(13, 0))
            ->map(fn ($d) => $valid()->whereDate('created_at', today()->subDays($d))->count())
            ->all();

        return [
            Stat::make('À livrer / retirer aujourd’hui', $today)
                ->description("{$week} sur les 7 prochains jours")
                ->color($today ? 'danger' : 'gray'),
            Stat::make('À confirmer', $toConfirm)
                ->description($toConfirm ? 'Nouvelles commandes en attente' : 'Tout est à jour')
                ->color($toConfirm ? 'warning' : 'success'),
            Stat::make('Chiffre d’affaires du mois', $fcfa($revenue))
                ->description($lastMonth ? 'Même période le mois dernier : '.$fcfa($lastMonth) : 'Commandes reçues ce mois-ci')
                ->chart($trend)
                ->color('primary'),
            Stat::make('Mobile Money reçu ce mois', $fcfa($deposits))
                ->description('Acomptes et paiements en ligne'),
        ];
    }
}
