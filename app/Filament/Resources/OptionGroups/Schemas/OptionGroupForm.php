<?php

namespace App\Filament\Resources\OptionGroups\Schemas;

use App\Enums\OptionSelection;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/** Groupe d'options réutilisable (Parfum, Garniture…) et ses choix avec supplément. */
class OptionGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 3])->schema([
                TextInput::make('name')->label('Nom')->placeholder('Parfum')->required(),
                Select::make('selection')->label('Type de choix')->options(OptionSelection::class)->default(OptionSelection::Single)->required(),
                Toggle::make('is_required')->label('Choix obligatoire')->inline(false),
            ]),
            Section::make('Choix proposés')->schema([
                Repeater::make('options')
                    ->hiddenLabel()
                    ->relationship()
                    ->orderColumn('position')
                    ->reorderable()
                    ->addActionLabel('Ajouter un choix')
                    ->columns(['default' => 2, 'sm' => 3])
                    ->schema([
                        TextInput::make('label')->label('Libellé')->required()->columnSpan(['default' => 2, 'sm' => 1]),
                        TextInput::make('price_delta')->label('Supplément')->numeric()->default(0)->suffix('F'),
                        Toggle::make('is_active')->label('Proposé')->default(true)->inline(false),
                    ]),
            ]),
        ]);
    }
}
