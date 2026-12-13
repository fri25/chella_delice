<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum BlockedDateReason: string implements HasLabel
{
    case Closed = 'closed';
    case Full = 'full';

    public function label(): string
    {
        return match ($this) {
            self::Closed => 'Fermeture',
            self::Full => 'Complet',
        };
    }

    /** Libellé affiché par Filament. */
    public function getLabel(): string
    {
        return $this->label();
    }
}
