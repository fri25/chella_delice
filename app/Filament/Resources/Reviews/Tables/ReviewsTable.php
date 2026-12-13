<?php

namespace App\Filament\Resources\Reviews\Tables;

use App\Enums\ReviewStatus;
use App\Models\Review;
use App\Services\Media\ImageOptimizer;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('photo')->label('Photo')->disk('public')->square()->imageSize(48)
                    ->state(fn (Review $record) => $record->photo ? ImageOptimizer::thumbPath($record->photo) : null),
                TextColumn::make('customer_name')->label('Client')->weight('medium')->searchable()
                    ->description(fn (Review $record) => $record->rating
                        ? str_repeat('★', $record->rating).str_repeat('☆', 5 - $record->rating)
                        : 'Sans note'),
                TextColumn::make('comment')->label('Message')->limit(80)->wrap()->placeholder('—'),
                TextColumn::make('source')->label('Reçu via')->badge()->color('gray')->placeholder('—')->toggleable(),
                TextColumn::make('status')->label('Statut')->badge(),
                TextColumn::make('created_at')->label('Reçu le')->date('j M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('source')->label('Reçu via')->options(array_combine(Review::SOURCES, Review::SOURCES)),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Publier')
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('success')
                    ->visible(fn (Review $record) => $record->status !== ReviewStatus::Approved)
                    ->action(fn (Review $record) => self::moderate(collect([$record]), ReviewStatus::Approved)),
                Action::make('reject')
                    ->label('Refuser')
                    ->icon(Heroicon::OutlinedXMark)
                    ->color('danger')
                    ->visible(fn (Review $record) => $record->status !== ReviewStatus::Rejected)
                    ->action(fn (Review $record) => self::moderate(collect([$record]), ReviewStatus::Rejected)),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkAction::make('approveAll')
                    ->label('Publier la sélection')
                    ->icon(Heroicon::OutlinedCheck)
                    ->action(fn (Collection $records) => self::moderate($records, ReviewStatus::Approved)),
            ]);
    }

    private static function moderate(Collection $reviews, ReviewStatus $status): void
    {
        $reviews->each(fn (Review $record) => $record->update([
            'status' => $status,
            'published_at' => $status === ReviewStatus::Approved ? ($record->published_at ?? now()) : null,
        ]));
    }
}
