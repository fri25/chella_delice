<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProductAvailability: string implements HasLabel
{
    case OnOrder = 'on_order';
    case Available = 'available';

    public function label(): string
    {
        return match ($this) {
            self::OnOrder => 'Sur commande',
            self::Available => 'Disponible',
        };
    }

    /** Libellé affiché par Filament. */
    public function getLabel(): string
    {
        return $this->label();
    }
}
