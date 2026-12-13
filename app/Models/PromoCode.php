<?php

namespace App\Models;

use App\Enums\PromoType;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_amount', 'starts_at', 'ends_at', 'max_uses', 'used_count', 'is_active'];

    protected function casts(): array
    {
        return [
            'type' => PromoType::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function isUsableFor(int $subtotal): bool
    {
        return $this->is_active
            && $subtotal >= $this->min_amount
            && ($this->starts_at === null || $this->starts_at->isPast())
            && ($this->ends_at === null || $this->ends_at->isFuture())
            && ($this->max_uses === null || $this->used_count < $this->max_uses);
    }

    public function discountFor(int $subtotal): int
    {
        $discount = $this->type === PromoType::Percent
            ? intdiv($subtotal * $this->value, 100)
            : $this->value;

        return min($discount, $subtotal);
    }
}
