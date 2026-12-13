<?php

namespace App\Filament\Resources\BlockedDates\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class BlockedDatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('date')
            ->columns([
                TextColumn::make('date')->label('Date')->date('l j F Y')->sortable(),
                TextColumn::make('reason')->label('Motif')->badge(),
                TextColumn::make('note')->label('Note')->placeholder('—'),
            ])
            ->filters([
                Filter::make('upcoming')->label('À venir uniquement')->default()
                    ->query(fn ($query) => $query->whereDate('date', '>=', today())),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
