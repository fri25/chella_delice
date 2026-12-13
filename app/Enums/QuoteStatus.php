<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum QuoteStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case Contacted = 'contacted';
    case Accepted = 'accepted';
    case Declined = 'declined';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Nouvelle',
            self::Contacted => 'Contacté',
            self::Accepted => 'Acceptée',
            self::Declined => 'Refusée',
        };
    }

    /** Libellé affiché par Filament. */
    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'warning',
            self::Contacted => 'info',
            self::Accepted => 'success',
            self::Declined => 'gray',
        };
    }
}
