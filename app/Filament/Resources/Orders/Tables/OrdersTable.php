<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\FulfillmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Orders\OrderStatusActions;
use App\Models\Order;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('scheduled_at')
            ->columns([
                TextColumn::make('number')
                    ->label('N°')
                    ->weight('bold')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('customer_name')
                    ->label('Client')
                    ->description(fn (Order $record) => $record->customer_phone)
                    ->searchable(['customer_name', 'customer_phone']),
                TextColumn::make('scheduled_at')
                    ->label('Pour le')
                    ->dateTime('D j M, H\hi')
                    ->sortable()
                    ->color(fn (Order $record) => $record->scheduled_at->isToday() ? 'danger' : null),
                TextColumn::make('fulfillment')
                    ->label('Mode')
                    ->badge()
                    ->color(fn (FulfillmentType $state) => $state === FulfillmentType::Delivery ? 'info' : 'gray')
                    ->description(fn (Order $record) => $record->deliveryZone?->name)
                    ->toggleable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('XOF', locale: 'fr', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge(),
                TextColumn::make('payment_status')
                    ->label('Paiement')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Reçue le')
                    ->dateTime('j M Y, H\hi')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(OrderStatus::class)
                    ->multiple(),
                SelectFilter::make('payment_status')
                    ->label('Paiement')
                    ->options(PaymentStatus::class),
                SelectFilter::make('fulfillment')
                    ->label('Mode')
                    ->options(FulfillmentType::class),
                Filter::make('scheduled_at')
                    ->label('Date de retrait / livraison')
                    ->schema([
                        DatePicker::make('from')->label('Du'),
                        DatePicker::make('until')->label('Au'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('scheduled_at', '>=', $d))
                        ->when($data['until'] ?? null, fn ($q, $d) => $q->whereDate('scheduled_at', '<=', $d))),
            ])
            ->recordActions([
                ViewAction::make()->label('Ouvrir'),
                ActionGroup::make(OrderStatusActions::make()),
            ])
            ->emptyStateHeading('Aucune commande')
            ->poll('60s');
    }
}
