<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMode: string implements HasLabel
{
    case DepositOnline = 'deposit_online';
    case FullOnline = 'full_online';
    case OnPickup = 'on_pickup';

    public function label(): string
    {
        return match ($this) {
            self::DepositOnline => 'Acompte Mobile Money',
            self::FullOnline => 'Paiement complet Mobile Money',
            self::OnPickup => 'Paiement au retrait ou à la livraison',
        };
    }

    /** Libellé affiché par Filament. */
    public function getLabel(): string
    {
        return $this->label();
    }
}
