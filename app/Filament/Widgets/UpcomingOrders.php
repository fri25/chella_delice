<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Prochaines commandes à préparer (hors annulées / livrées). */
class UpcomingOrders extends TableWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Prochaines commandes';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Order::query()
                ->whereIn('status', [OrderStatus::Received, OrderStatus::Confirmed, OrderStatus::InPreparation, OrderStatus::Ready])
                ->where('scheduled_at', '>=', today())
                ->orderBy('scheduled_at'))
            ->columns([
                TextColumn::make('scheduled_at')->label('Pour le')->dateTime('D j M, H\hi'),
                TextColumn::make('customer_name')->label('Client')->description(fn (Order $record) => $record->number),
                TextColumn::make('status')->label('Statut')->badge(),
            ])
            ->recordUrl(fn (Order $record) => OrderResource::getUrl('view', ['record' => $record]))
            ->paginated([5])
            ->emptyStateHeading('Aucune commande à venir');
    }
}
