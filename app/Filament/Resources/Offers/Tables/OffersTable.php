<?php

namespace App\Filament\Resources\Offers\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class OffersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('title')->label('Offre')->weight('medium')->description(fn ($record) => $record->subtitle),
                TextColumn::make('starts_at')->label('Du')->date('j M Y')->placeholder('—'),
                TextColumn::make('ends_at')->label('Au')->date('j M Y')->placeholder('—'),
                ToggleColumn::make('is_active')->label('Active'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
