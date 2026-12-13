<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Enums\TransactionStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Payment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/** Historique des transactions Mobile Money (lecture seule : la source de vérité est l'agrégateur). */
class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('order'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order.number')->label('Commande')->weight('medium')->searchable()
                    ->url(fn (Payment $record) => OrderResource::getUrl('view', ['record' => $record->order])),
                TextColumn::make('kind')->label('Type'),
                TextColumn::make('amount')->label('Montant')->money('XOF', locale: 'fr', decimalPlaces: 0)->sortable(),
                TextColumn::make('status')->label('État')->badge(),
                TextColumn::make('provider')->label('Via')->description(fn (Payment $record) => $record->payment_method)->toggleable(),
                TextColumn::make('provider_reference')->label('Référence')->copyable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('paid_at')->label('Payé le')->dateTime('j M Y, H\hi')->placeholder('—')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('État')->options(TransactionStatus::class),
            ]);
    }
}
