<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Support\Fields;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(['default' => 1, 'md' => 2])->schema([
                ...Fields::nameAndSlug('/catalogue/'),
                Textarea::make('description')->label('Description')->rows(3)->columnSpanFull(),
                Fields::image('image', 'categories'),
                Fields::position(),
                Toggle::make('is_visible')->label('Visible sur le site')->default(true),
            ]),
        ]);
    }
}
