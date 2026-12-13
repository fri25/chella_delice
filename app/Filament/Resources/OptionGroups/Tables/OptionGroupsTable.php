<?php

namespace App\Filament\Resources\OptionGroups\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OptionGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('name')->label('Nom')->weight('medium'),
                TextColumn::make('options.label')->label('Choix')->badge()->limitList(4),
                IconColumn::make('is_required')->label('Obligatoire')->boolean(),
                TextColumn::make('products_count')->label('Produits')->counts('products'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
