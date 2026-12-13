<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/** Champs réutilisés par plusieurs formulaires du back-office. */
class Fields
{
    /** Nom + lien (slug) généré automatiquement. @return array{TextInput, TextInput} */
    public static function nameAndSlug(string $prefix): array
    {
        return [
            TextInput::make('name')
                ->label('Nom')
                ->required()
                ->maxLength(150)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state, string $operation) {
                    if ($operation === 'create' || $get('slug') === Str::slug($old ?? '')) {
                        $set('slug', Str::slug($state ?? ''));
                    }
                }),
            TextInput::make('slug')
                ->label('Lien de la page')
                ->prefix($prefix)
                ->required()
                ->alphaDash()
                ->unique(ignoreRecord: true),
        ];
    }

    public static function image(string $name, string $directory, string $label = 'Photo'): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->maxSize(config('shop.images.max_upload_kb'))
            ->helperText('La photo est automatiquement allégée (WebP).');
    }

    public static function position(): TextInput
    {
        return TextInput::make('position')->label('Ordre d’affichage')->numeric()->default(0);
    }
}
