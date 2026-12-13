<?php

namespace App\Filament\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\BlockedDates\BlockedDateResource;
use App\Models\BlockedDate;
use App\Models\Order;
use App\Services\Settings\Settings;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

/**
 * Agenda des retraits / livraisons, jour par jour, avec les jours bloqués et la charge.
 * Vue liste (plus lisible sur téléphone qu'une grille mensuelle).
 */
class OrderCalendar extends Page
{
    protected string $view = 'filament.pages.order-calendar';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static string|\UnitEnum|null $navigationGroup = 'Commandes';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Calendrier';

    protected static ?string $title = 'Calendrier des commandes';

    /** Décalage en semaines (0 = à partir d'aujourd'hui). */
    public int $week = 0;

    public function previousWeeks(): void
    {
        $this->week -= 2;
    }

    public function nextWeeks(): void
    {
        $this->week += 2;
    }

    public function today(): void
    {
        $this->week = 0;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('block')
                ->label('Bloquer un jour')
                ->icon(Heroicon::OutlinedNoSymbol)
                ->color('gray')
                ->url(BlockedDateResource::getUrl('create')),
        ];
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $from = CarbonImmutable::today()->addWeeks($this->week);
        $to = $from->addDays(13)->endOfDay();

        $orders = Order::query()
            ->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::PendingPayment])
            ->whereBetween('scheduled_at', [$from, $to])
            ->with('items')
            ->orderBy('scheduled_at')
            ->get()
            ->groupBy(fn (Order $o) => $o->scheduled_at->toDateString());

        $blocked = BlockedDate::whereDate('date', '>=', $from)->whereDate('date', '<=', $to)->get()
            ->keyBy(fn (BlockedDate $b) => $b->date->toDateString());

        $settings = app(Settings::class);
        $days = collect(range(0, 13))->map(fn ($i) => $from->addDays($i))->map(fn (CarbonImmutable $day) => [
            'date' => $day,
            'orders' => $orders->get($day->toDateString(), collect()),
            'blocked' => $blocked->get($day->toDateString()),
            'closed' => in_array($day->dayOfWeekIso, $settings->closedWeekdays(), true),
        ]);

        return [
            'days' => $days,
            'capacity' => $settings->dailyCapacity(),
            'from' => $from,
            'to' => $to,
        ];
    }
}
