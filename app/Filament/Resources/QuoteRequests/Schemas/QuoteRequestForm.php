<?php

namespace App\Filament\Resources\QuoteRequests\Schemas;

use App\Enums\QuoteStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QuoteRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Demande')->columns(['default' => 1, 'md' => 2])->schema([
                Textarea::make('message')->label('Message')->rows(5)->columnSpanFull()->disabled(),
                TextInput::make('event_type')->label('Événement'),
                DatePicker::make('event_date')->label('Date'),
                TextInput::make('guests')->label('Nombre de personnes')->numeric(),
                TextInput::make('budget')->label('Budget')->numeric()->suffix('FCFA'),
            ]),
            Section::make('Contact')->columns(['default' => 1, 'md' => 2])->schema([
                TextInput::make('name')->label('Nom')->required(),
                TextInput::make('organization')->label('Organisation'),
                TextInput::make('phone')->label('Téléphone')->tel()->required(),
                TextInput::make('email')->label('E-mail')->email(),
                Select::make('status')->label('Statut')->options(QuoteStatus::class)->required(),
            ]),
        ]);
    }
}
