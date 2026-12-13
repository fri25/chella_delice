<?php

namespace App\Filament\Resources\Products\Tables;

use App\Enums\ProductAvailability;
use App\Models\Product;
use App\Services\Media\ImageOptimizer;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['images', 'category']))
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                ImageColumn::make('cover')
                    ->label('')
                    ->state(fn (Product $record) => ImageOptimizer::url($record->images->first()?->path, thumb: true))
                    ->imageSize(48)
                    ->circular(),
                TextColumn::make('name')
                    ->label('Produit')
                    ->searchable()
                    ->weight('medium')
                    ->description(fn (Product $record) => $record->category?->name),
                TextColumn::make('base_price')
                    ->label('Prix')
                    ->money('XOF', locale: 'fr', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('availability')
                    ->label('Dispo.')
                    ->badge()
                    ->color(fn (ProductAvailability $state) => $state === ProductAvailability::Available ? 'success' : 'gray')
                    ->toggleable(),
                ToggleColumn::make('is_visible')->label('Visible'),
                ToggleColumn::make('is_featured')->label('En avant')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('category')->label('Catégorie')->relationship('category', 'name'),
                TernaryFilter::make('is_visible')->label('Visible'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                ActionGroup::make([
                    Action::make('see')
                        ->label('Voir sur le site')
                        ->icon(Heroicon::OutlinedEye)
                        ->url(fn (Product $record) => route('products.show', $record), shouldOpenInNewTab: true),
                    DeleteAction::make(),
                    RestoreAction::make(),
                    ForceDeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
