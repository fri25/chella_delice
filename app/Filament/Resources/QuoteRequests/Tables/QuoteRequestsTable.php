<?php

namespace App\Filament\Resources\QuoteRequests\Tables;

use App\Enums\QuoteStatus;
use App\Filament\Resources\Orders\Schemas\OrderInfolist;
use App\Models\QuoteRequest;
use App\Services\WhatsApp\WhatsAppLink;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuoteRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Contact')->weight('medium')->searchable()
                    ->description(fn (QuoteRequest $record) => $record->organization),
                TextColumn::make('event_type')->label('Événement')
                    ->description(fn (QuoteRequest $record) => $record->event_date?->translatedFormat('j M Y'))
                    ->placeholder('—'),
                TextColumn::make('guests')->label('Pers.')->placeholder('—'),
                TextColumn::make('budget')->label('Budget')->money('XOF', locale: 'fr', decimalPlaces: 0)->placeholder('—')->toggleable(),
                SelectColumn::make('status')->label('Statut')->options(QuoteStatus::class)->selectablePlaceholder(false),
                TextColumn::make('created_at')->label('Reçue le')->date('j M')->sortable(),
            ])
            ->filters([SelectFilter::make('status')->label('Statut')->options(QuoteStatus::class)])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('success')
                    ->url(fn (QuoteRequest $record) => app(WhatsAppLink::class)->to(
                        "Bonjour {$record->name}, c'est Les Délices De Chella au sujet de votre demande de devis.",
                        OrderInfolist::internationalPhone($record->phone),
                    ), shouldOpenInNewTab: true),
                EditAction::make()->label('Détail'),
                DeleteAction::make(),
            ]);
    }
}
