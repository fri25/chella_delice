<?php

namespace App\Filament\Resources\DeliveryZones\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class DeliveryZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('name')->label('Zone')->weight('medium'),
                // Frais modifiables directement dans la liste.
                TextInputColumn::make('fee')->label('Frais (FCFA)')->type('number')->rules(['required', 'integer', 'min:0']),
                ToggleColumn::make('is_active')->label('Desservie'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
