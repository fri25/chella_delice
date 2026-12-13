<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum OptionSelection: string implements HasLabel
{
    case Single = 'single';
    case Multiple = 'multiple';

    public function label(): string
    {
        return match ($this) {
            self::Single => 'Choix unique',
            self::Multiple => 'Choix multiple',
        };
    }

    /** Libellé affiché par Filament. */
    public function getLabel(): string
    {
        return $this->label();
    }
}
