<?php

namespace App\Filament\Resources\Reviews\Schemas;

use App\Enums\ReviewStatus;
use App\Filament\Support\Fields;
use App\Models\Review;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Retour client')
                ->description('Recopiez un message reçu ou ajoutez une capture d’écran / une photo envoyée par la cliente. Un texte ou une photo suffit.')
                ->columns(['default' => 1, 'md' => 3])
                ->schema([
                    TextInput::make('customer_name')->label('Client')->placeholder('Ex. : Ama K.')->required()->maxLength(80),
                    Select::make('source')->label('Reçu via')
                        ->options(array_combine(Review::SOURCES, Review::SOURCES))
                        ->placeholder('—'),
                    Select::make('rating')->label('Note')
                        ->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★'])
                        ->placeholder('Sans note')
                        ->helperText('Facultatif.'),
                    Textarea::make('comment')->label('Message du client')->rows(4)->maxLength(1000)
                        ->requiredWithout('photo')
                        ->validationMessages(['required_without' => 'Ajoutez un message ou une photo.'])
                        ->columnSpanFull(),
                    Fields::image('photo', 'reviews', 'Photo ou capture d’écran')
                        ->requiredWithout('comment')
                        ->validationMessages(['required_without' => 'Ajoutez un message ou une photo.'])
                        ->helperText('Avant d’ajouter une capture, masquez les numéros de téléphone et les photos de profil. La photo est automatiquement allégée.')
                        ->columnSpanFull(),
                    Select::make('product_id')->label('Produit concerné')->relationship('product', 'name')->searchable()->preload(),
                    Select::make('status')->label('Statut')->options(ReviewStatus::class)
                        ->default(ReviewStatus::Approved->value)
                        ->required()
                        ->helperText('« Publié » : visible tout de suite sur le site.'),
                ]),
        ]);
    }
}
