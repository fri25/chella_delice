<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable()->weight('medium'),
                TextColumn::make('products_count')->label('Produits')->counts('products'),
                ToggleColumn::make('is_visible')->label('Visible'),
            ])
            ->recordActions([
                EditAction::make(),
                // Une catégorie contenant des produits ne peut pas être supprimée (contrainte en base).
                DeleteAction::make()->hidden(fn ($record) => $record->products()->withTrashed()->exists()),
            ]);
    }
}
