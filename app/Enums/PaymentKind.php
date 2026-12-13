<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentKind: string implements HasLabel
{
    case Deposit = 'deposit';
    case Balance = 'balance';
    case Full = 'full';

    public function label(): string
    {
        return match ($this) {
            self::Deposit => 'Acompte',
            self::Balance => 'Solde',
            self::Full => 'Paiement complet',
        };
    }

    /** Libellé affiché par Filament. */
    public function getLabel(): string
    {
        return $this->label();
    }
}
