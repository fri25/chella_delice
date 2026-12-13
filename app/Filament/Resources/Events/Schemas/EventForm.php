<?php

namespace App\Filament\Resources\Events\Schemas;

use App\Filament\Support\Fields;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 2])->schema([
                ...Fields::nameAndSlug('/occasions/'),
                Textarea::make('description')->label('Description (référencement)')->rows(3)->columnSpanFull(),
                Fields::image('image', 'events'),
                Fields::position(),
                Toggle::make('is_visible')->label('Visible sur le site')->default(true),
            ]),
        ]);
    }
}
