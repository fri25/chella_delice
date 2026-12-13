<?php

namespace App\Services\Settings;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Réglages modifiables depuis le back-office, avec repli sur config/shop.php.
 * Clés : deposit_rate, pay_on_pickup_max, daily_capacity, closed_weekdays, opening_hours…
 */
class Settings
{
    private const CACHE_KEY = 'shop.settings';

    private const DEFAULTS = [
        'deposit_rate' => 'shop.orders.deposit_rate',
        'pay_on_pickup_max' => 'shop.orders.pay_on_pickup_max',
        'daily_capacity' => 'shop.orders.daily_capacity',
        'unpaid_expiry_hours' => 'shop.orders.unpaid_expiry_hours',
        'closed_weekdays' => 'shop.orders.closed_weekdays',
        'opening_hours' => 'shop.opening_hours',
    ];

    public function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::pluck('value', 'key')->all());

        if (array_key_exists($key, $all)) {
            return $all[$key];
        }

        return isset(self::DEFAULTS[$key]) ? config(self::DEFAULTS[$key], $default) : $default;
    }

    public function set(string $key, mixed $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget(self::CACHE_KEY);
    }

    public function depositRate(): int
    {
        return (int) $this->get('deposit_rate');
    }

    public function payOnPickupMax(): int
    {
        return (int) $this->get('pay_on_pickup_max');
    }

    public function dailyCapacity(): int
    {
        return (int) $this->get('daily_capacity');
    }

    /** @return list<int> jours de fermeture ISO (1 = lundi … 7 = dimanche) */
    public function closedWeekdays(): array
    {
        return array_map('intval', (array) $this->get('closed_weekdays', []));
    }
}
