<?php

namespace App\Services\Payments;

use App\Enums\TransactionStatus;

/** Statut vérifié d'une transaction (webhook ou interrogation de l'API). */
final readonly class PaymentResult
{
    public function __construct(
        public string $reference,
        public TransactionStatus $status,
        public int $amount,
        public ?string $method = null,
        public array $raw = [],
    ) {}
}
