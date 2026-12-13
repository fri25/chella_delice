<?php

namespace App\Filament\Resources\PromoCodes\Tables;

use App\Enums\PromoType;
use App\Models\PromoCode;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PromoCodesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('code')->label('Code')->weight('bold')->copyable()->searchable(),
                TextColumn::make('value')->label('Remise')
                    ->formatStateUsing(fn ($state, PromoCode $record) => $record->type === PromoType::Percent ? "{$state} %" : number_format($state, 0, ',', ' ').' F'),
                TextColumn::make('ends_at')->label('Jusqu’au')->date('j M Y')->placeholder('Sans limite'),
                TextColumn::make('used_count')->label('Utilisé')
                    ->formatStateUsing(fn ($state, PromoCode $record) => $record->max_uses ? "{$state} / {$record->max_uses}" : (string) $state),
                ToggleColumn::make('is_active')->label('Actif'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
