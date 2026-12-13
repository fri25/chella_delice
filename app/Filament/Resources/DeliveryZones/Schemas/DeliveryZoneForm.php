<?php

namespace App\Filament\Resources\DeliveryZones\Schemas;

use App\Filament\Support\Fields;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliveryZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 2])->schema([
                TextInput::make('name')->label('Zone')->placeholder('Abomey-Calavi')->required(),
                TextInput::make('fee')->label('Frais de livraison')->numeric()->minValue(0)->suffix('FCFA')->required(),
                Fields::position(),
                Toggle::make('is_active')->label('Zone desservie')->default(true)->inline(false),
            ]),
        ]);
    }
}
