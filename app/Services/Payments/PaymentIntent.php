<?php

namespace App\Services\Payments;

/** Transaction créée chez l'agrégateur : on redirige le client vers $checkoutUrl. */
final readonly class PaymentIntent
{
    public function __construct(
        public string $reference,
        public string $checkoutUrl,
        public array $raw = [],
    ) {}
}
