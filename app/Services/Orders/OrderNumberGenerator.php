<?php

namespace App\Services\Orders;

use App\Models\Order;

/** Numéros lisibles : CHD-2026-00042. À appeler dans la transaction de création. */
class OrderNumberGenerator
{
    public function next(): string
    {
        $prefix = config('shop.orders.number_prefix').'-'.now()->year.'-';

        $last = Order::where('number', 'like', $prefix.'%')->lockForUpdate()->max('number');
        $sequence = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
    }
}
