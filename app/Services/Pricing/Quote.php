<?php

namespace App\Services\Pricing;

/** Résultat chiffré d'un panier, toujours calculé côté serveur. Montants en FCFA. */
final readonly class Quote
{
    /**
     * @param  list<PricedLine>  $lines
     */
    public function __construct(
        public array $lines,
        public int $subtotal,
        public int $deliveryFee,
        public int $discount,
        public int $total,
        public int $depositRate,
        public int $depositAmount,
        public bool $hasCustomItems,
        public int $maxLeadHours,
        public ?string $promoCode = null, // code promo effectivement appliqué
    ) {}

    public function isEmpty(): bool
    {
        return $this->lines === [];
    }

    public function itemCount(): int
    {
        return array_sum(array_map(fn (PricedLine $l) => $l->line->quantity, $this->lines));
    }
}
