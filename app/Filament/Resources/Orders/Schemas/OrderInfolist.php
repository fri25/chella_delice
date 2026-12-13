<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\FulfillmentType;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\WhatsApp\WhatsAppLink;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $fcfa = fn ($state) => number_format((int) $state, 0, ',', ' ').' FCFA';

        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Grid::make(1)->columnSpan(['lg' => 2])->schema([
                    Section::make('Articles')
                        ->icon(Heroicon::OutlinedCake)
                        ->schema([
                            RepeatableEntry::make('items')
                                ->hiddenLabel()
                                ->columns(['default' => 1, 'sm' => 3])
                                ->schema([
                                    TextEntry::make('product_name')
                                        ->hiddenLabel()
                                        ->weight('bold')
                                        ->formatStateUsing(fn ($state, OrderItem $record) => "{$record->quantity} × {$state}")
                                        ->helperText(fn (OrderItem $record) => $record->variant_label),
                                    TextEntry::make('customization')
                                        ->hiddenLabel()
                                        ->state(fn (OrderItem $record) => self::customizationLines($record))
                                        ->listWithLineBreaks()
                                        ->placeholder('—'),
                                    TextEntry::make('line_total')
                                        ->hiddenLabel()
                                        ->formatStateUsing($fcfa)
                                        ->alignEnd(),
                                    ImageEntry::make('inspiration_photo')
                                        ->label('Photo d’inspiration')
                                        ->disk('local')
                                        ->visibility('private')
                                        ->imageHeight(180)
                                        ->visible(fn (OrderItem $record) => filled($record->inspiration_photo))
                                        ->columnSpanFull(),
                                ]),
                        ]),

                    Section::make('Paiement')
                        ->icon(Heroicon::OutlinedBanknotes)
                        ->columns(['default' => 2, 'sm' => 4])
                        ->schema([
                            TextEntry::make('subtotal')->label('Sous-total')->formatStateUsing($fcfa),
                            TextEntry::make('delivery_fee')->label('Livraison')->formatStateUsing($fcfa),
                            TextEntry::make('discount')->label('Réduction')->formatStateUsing($fcfa)
                                ->helperText(fn (Order $record) => $record->promoCode?->code),
                            TextEntry::make('total')->label('Total')->formatStateUsing($fcfa)->weight('bold'),
                            TextEntry::make('payment_mode')->label('Mode')->columnSpan(2),
                            TextEntry::make('payment_status')->label('État')->badge(),
                            TextEntry::make('balance')->label('Reste à encaisser')
                                ->state(fn (Order $record) => $record->balanceDue())
                                ->formatStateUsing($fcfa)
                                ->color(fn (Order $record) => $record->balanceDue() ? 'danger' : 'success')
                                ->weight('bold'),
                            RepeatableEntry::make('payments')
                                ->label('Transactions Mobile Money')
                                ->columnSpanFull()
                                ->columns(4)
                                ->visible(fn (Order $record) => $record->payments->isNotEmpty())
                                ->schema([
                                    TextEntry::make('kind')->hiddenLabel(),
                                    TextEntry::make('amount')->hiddenLabel()->formatStateUsing($fcfa),
                                    TextEntry::make('status')->hiddenLabel()->badge(),
                                    TextEntry::make('paid_at')->hiddenLabel()->dateTime('j M Y, H\hi')->placeholder('—'),
                                ]),
                        ]),
                ]),

                Grid::make(1)->schema([
                    Section::make('Statut')
                        ->schema([
                            TextEntry::make('status')->hiddenLabel()->badge()->size('lg'),
                            RepeatableEntry::make('statusHistory')
                                ->label('Historique')
                                ->contained(false)
                                ->schema([
                                    TextEntry::make('to')
                                        ->hiddenLabel()
                                        ->formatStateUsing(fn ($state, $record) => $state->label().' — '.$record->created_at->translatedFormat('j M, H\hi'))
                                        ->helperText(fn ($record) => trim(($record->user?->name ? "par {$record->user->name}" : '').' '.($record->note ?? '')) ?: null),
                                ]),
                        ]),

                    Section::make('Client')
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            TextEntry::make('customer_name')->hiddenLabel()->weight('bold')
                                ->helperText(fn (Order $record) => $record->anonymized_at
                                    ? 'Données personnelles anonymisées le '.$record->anonymized_at->format('d/m/Y').' (durée de conservation dépassée).'
                                    : null),
                            TextEntry::make('customer_phone')
                                ->label('Téléphone')
                                ->visible(fn (Order $record) => filled($record->customer_phone))
                                ->icon(Heroicon::OutlinedPhone)
                                ->url(fn (Order $record) => 'tel:'.preg_replace('/[^\d+]/', '', $record->customer_phone)),
                            TextEntry::make('whatsapp')
                                ->hiddenLabel()
                                ->state('Écrire sur WhatsApp')
                                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                                ->color('success')
                                ->visible(fn (Order $record) => filled($record->customer_phone))
                                ->url(fn (Order $record) => app(WhatsAppLink::class)->to(
                                    "Bonjour {$record->customer_name}, c'est Les Délices De Chella au sujet de votre commande {$record->number}.",
                                    self::internationalPhone($record->customer_phone),
                                ), shouldOpenInNewTab: true),
                            TextEntry::make('customer_email')->label('E-mail')->placeholder('—'),
                            TextEntry::make('customer_area')->label('Quartier')->placeholder('—'),
                            TextEntry::make('notes')->label('Remarques')->placeholder('—'),
                        ]),

                    Section::make('Retrait / livraison')
                        ->icon(Heroicon::OutlinedTruck)
                        ->schema([
                            TextEntry::make('scheduled_at')->label('Date')->dateTime('l j F Y, H\hi')->weight('bold'),
                            TextEntry::make('fulfillment')->label('Mode')->badge(),
                            TextEntry::make('deliveryZone.name')->label('Zone')
                                ->visible(fn (Order $record) => $record->fulfillment === FulfillmentType::Delivery),
                            TextEntry::make('delivery_address')->label('Adresse')
                                ->visible(fn (Order $record) => $record->fulfillment === FulfillmentType::Delivery),
                            TextEntry::make('created_at')->label('Commande passée le')->dateTime('j M Y, H\hi'),
                            TextEntry::make('source')->label('Provenance')->placeholder('—'),
                        ]),
                ]),
            ]);
    }

    /** @return list<string> */
    public static function customizationLines(OrderItem $item): array
    {
        $c = $item->customization ?? [];

        return array_values(array_filter([
            ...array_map(fn ($o) => "{$o['group']} : {$o['label']}", $c['options'] ?? []),
            ! empty($c['message']) ? "Texte : « {$c['message']} »" : null,
            ! empty($c['theme']) ? "Thème : {$c['theme']}" : null,
        ]));
    }

    /** Numéro au format international pour wa.me (préfixe Bénin 229 si absent). */
    public static function internationalPhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        return str_starts_with($digits, '229') ? $digits : '229'.$digits;
    }
}
