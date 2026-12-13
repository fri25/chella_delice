<?php

namespace App\Models;

use App\Enums\FulfillmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMode;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'number', 'tracking_token',
        'customer_name', 'customer_phone', 'customer_email', 'customer_area', 'notes',
        'fulfillment', 'delivery_zone_id', 'delivery_address', 'scheduled_at',
        'subtotal', 'delivery_fee', 'discount', 'total', 'deposit_rate', 'deposit_amount', 'amount_paid',
        'promo_code_id', 'payment_mode', 'status', 'payment_status', 'confirmed_at', 'cancelled_at', 'source',
    ];

    protected $hidden = ['tracking_token'];

    protected function casts(): array
    {
        return [
            'fulfillment' => FulfillmentType::class,
            'payment_mode' => PaymentMode::class,
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'scheduled_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'anonymized_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest('id');
    }

    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function balanceDue(): int
    {
        return max(0, $this->total - $this->amount_paid);
    }
}
