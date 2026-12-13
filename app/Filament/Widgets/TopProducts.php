<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\OrderItem;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/** Produits les plus vendus sur les 90 derniers jours. */
class TopProducts extends TableWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Meilleures ventes (90 jours)';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => OrderItem::query()
                ->selectRaw('MIN(order_items.id) as id, product_name, SUM(quantity) as sold, SUM(line_total) as revenue')
                ->whereHas('order', fn (Builder $query) => $query
                    ->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::PendingPayment])
                    ->where('created_at', '>=', now()->subDays(90)))
                ->groupBy('product_name')
                ->orderByDesc('sold'))
            ->columns([
                TextColumn::make('product_name')->label('Produit'),
                TextColumn::make('sold')->label('Vendus')->numeric(),
                TextColumn::make('revenue')->label('CA')->money('XOF', locale: 'fr', decimalPlaces: 0),
            ])
            ->paginated([5])
            ->emptyStateHeading('Pas encore de ventes');
    }
}
