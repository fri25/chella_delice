<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentProvider: string implements HasLabel
{
    case FedaPay = 'fedapay';
    case KkiaPay = 'kkiapay';

    public function label(): string
    {
        return match ($this) {
            self::FedaPay => 'FedaPay',
            self::KkiaPay => 'KkiaPay',
        };
    }

    /** Libellé affiché par Filament. */
    public function getLabel(): string
    {
        return $this->label();
    }
}
