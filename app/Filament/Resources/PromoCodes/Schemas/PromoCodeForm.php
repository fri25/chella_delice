<?php

namespace App\Filament\Resources\PromoCodes\Schemas;

use App\Enums\PromoType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PromoCodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 3])->schema([
                TextInput::make('code')->label('Code')->placeholder('NOEL2026')->required()->unique(ignoreRecord: true)
                    ->dehydrateStateUsing(fn (?string $state) => strtoupper(trim((string) $state))),
                Select::make('type')->label('Type')->options(PromoType::class)->default(PromoType::Percent)->required()->live(),
                TextInput::make('value')->label('Valeur')->numeric()->minValue(1)->required()
                    ->suffix(fn (Get $get) => $get('type') === PromoType::Fixed || $get('type') === 'fixed' ? 'FCFA' : '%')
                    ->maxValue(fn (Get $get) => $get('type') === PromoType::Fixed || $get('type') === 'fixed' ? null : 100),
                TextInput::make('min_amount')->label('Montant minimum')->numeric()->default(0)->suffix('FCFA'),
                DateTimePicker::make('starts_at')->label('Début')->native(false),
                DateTimePicker::make('ends_at')->label('Fin')->native(false)->after('starts_at'),
                TextInput::make('max_uses')->label('Utilisations max.')->numeric()->minValue(1)->placeholder('Illimité'),
                TextInput::make('used_count')->label('Déjà utilisé')->numeric()->disabled()->dehydrated(false),
                Toggle::make('is_active')->label('Actif')->default(true)->inline(false),
            ]),
        ]);
    }
}
