<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use App\Filament\Support\Fields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 2])->schema([
                Fields::image('image', 'gallery')->required()->columnSpanFull(),
                TextInput::make('title')->label('Légende')->placeholder('Gâteau licorne, 20 parts'),
                Select::make('event_id')->label('Occasion')->relationship('event', 'name')->preload(),
                Fields::position(),
                Toggle::make('is_visible')->label('Visible sur le site')->default(true),
            ]),
        ]);
    }
}
