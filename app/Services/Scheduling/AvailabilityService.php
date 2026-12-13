<?php

namespace App\Services\Scheduling;

use App\Enums\OrderStatus;
use App\Models\BlockedDate;
use App\Models\Order;
use App\Services\Settings\Settings;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

/** Dates de retrait / livraison autorisées : délai minimum, fermetures, jours complets. */
class AvailabilityService
{
    public function __construct(private Settings $settings) {}

    /** @return list<string> créneaux « H:i » proposés au client */
    public function timeSlots(): array
    {
        ['start' => $start, 'end' => $end, 'step_minutes' => $step] = config('shop.orders.time_slots');

        return collect(CarbonPeriod::create("today {$start}", "{$step} minutes", "today {$end}"))
            ->map(fn ($t) => $t->format('H:i'))
            ->all();
    }

    /** Première date/heure possible selon le délai minimum le plus long du panier. */
    public function earliest(int $maxLeadHours): CarbonImmutable
    {
        return CarbonImmutable::now()->addHours($maxLeadHours);
    }

    public function isAvailable(CarbonImmutable $at, int $maxLeadHours): bool
    {
        return $at->greaterThanOrEqualTo($this->earliest($maxLeadHours))
            && ! in_array($at->dayOfWeekIso, $this->settings->closedWeekdays(), true)
            && ! $this->blockedDays($at, $at)->contains($at->toDateString());
    }

    /**
     * Jours à griser dans le sélecteur de date.
     *
     * @return list<string> dates Y-m-d
     */
    public function unavailableDates(CarbonImmutable $from, CarbonImmutable $to, int $maxLeadHours): array
    {
        $earliest = $this->earliest($maxLeadHours)->startOfDay();
        $blocked = $this->blockedDays($from, $to);
        $closed = $this->settings->closedWeekdays();

        return collect(CarbonPeriod::create($from->startOfDay(), $to->startOfDay()))
            ->filter(fn ($d) => $d->lt($earliest)
                || in_array($d->dayOfWeekIso, $closed, true)
                || $blocked->contains($d->toDateString()))
            ->map(fn ($d) => $d->toDateString())
            ->values()
            ->all();
    }

    /** Jours bloqués manuellement + jours ayant atteint la capacité journalière. */
    private function blockedDays(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        $manual = BlockedDate::whereDate('date', '>=', $from->toDateString())
            ->whereDate('date', '<=', $to->toDateString())
            ->pluck('date')
            ->map(fn ($d) => $d->toDateString());

        $full = Order::query()
            ->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::PendingPayment])
            ->whereBetween('scheduled_at', [$from->startOfDay(), $to->endOfDay()])
            ->selectRaw('DATE(scheduled_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->havingRaw('COUNT(*) >= ?', [$this->settings->dailyCapacity()])
            ->pluck('day')
            ->map(fn ($d) => substr((string) $d, 0, 10));

        return $manual->merge($full)->unique()->values();
    }
}
