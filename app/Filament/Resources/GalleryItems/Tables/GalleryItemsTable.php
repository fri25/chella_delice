<?php

namespace App\Filament\Resources\GalleryItems\Tables;

use App\Models\GalleryItem;
use App\Services\Media\ImageOptimizer;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GalleryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                ImageColumn::make('thumb')->label('')
                    ->state(fn (GalleryItem $record) => ImageOptimizer::url($record->image, thumb: true))
                    ->imageSize(64),
                TextColumn::make('title')->label('Légende')->placeholder('—'),
                TextColumn::make('event.name')->label('Occasion')->badge()->placeholder('—'),
                ToggleColumn::make('is_visible')->label('Visible'),
            ])
            ->filters([SelectFilter::make('event')->label('Occasion')->relationship('event', 'name')])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
