<?php

namespace App\Filament\Resources\Offers\Schemas;

use App\Filament\Support\Fields;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/** Bannière d'accueil (Noël, Nouvel An, fête des mères…). */
class OfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 2])->schema([
                TextInput::make('title')->label('Titre')->placeholder('Bûches de Noël')->required()->maxLength(80),
                TextInput::make('subtitle')->label('Sous-titre')->maxLength(160),
                Fields::image('image', 'offers', 'Image de fond')->columnSpanFull(),
                TextInput::make('link')->label('Lien du bouton')->placeholder('/catalogue?occasion=...')->helperText('Vers une catégorie, une occasion ou un produit.'),
                Fields::position(),
                DateTimePicker::make('starts_at')->label('Affichée à partir du')->native(false),
                DateTimePicker::make('ends_at')->label('Jusqu’au')->native(false)->after('starts_at'),
                Toggle::make('is_active')->label('Active')->default(true),
            ]),
        ]);
    }
}
