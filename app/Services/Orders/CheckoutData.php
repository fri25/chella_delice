<?php

namespace App\Services\Orders;

use App\Enums\FulfillmentType;
use App\Enums\PaymentMode;
use Carbon\CarbonImmutable;

/** Données validées du formulaire de commande (construites par CheckoutRequest). */
final readonly class CheckoutData
{
    public function __construct(
        public string $customerName,
        public string $customerPhone,
        public ?string $customerEmail,
        public ?string $customerArea,
        public ?string $notes,
        public FulfillmentType $fulfillment,
        public ?int $deliveryZoneId,
        public ?string $deliveryAddress,
        public CarbonImmutable $scheduledAt,
        public PaymentMode $paymentMode,
        public ?string $promoCode = null,
        public ?string $source = null,
    ) {}
}
