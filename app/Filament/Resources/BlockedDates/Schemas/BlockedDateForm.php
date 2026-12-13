<?php

namespace App\Filament\Resources\BlockedDates\Schemas;

use App\Enums\BlockedDateReason;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/** Jours où aucune commande ne peut être prise (fermeture, carnet complet). */
class BlockedDateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 3])->schema([
                DatePicker::make('date')->label('Date')->required()->native(false)->displayFormat('l j F Y')
                    ->unique(ignoreRecord: true),
                Select::make('reason')->label('Motif')->options(BlockedDateReason::class)->default(BlockedDateReason::Closed)->required(),
                TextInput::make('note')->label('Note interne')->placeholder('Ex. : mariage à préparer'),
            ]),
        ]);
    }
}
