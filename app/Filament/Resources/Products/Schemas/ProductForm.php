<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Enums\ProductAvailability;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

/** Fiche produit, pensée pour être remplie depuis un téléphone. */
class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Grid::make(1)->columnSpan(['lg' => 2])->schema([
                    Section::make('Produit')->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(150)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state, string $operation) {
                                // Le lien (slug) suit le nom tant qu'il n'a pas été personnalisé.
                                if ($operation === 'create' || $get('slug') === Str::slug($old ?? '')) {
                                    $set('slug', Str::slug($state ?? ''));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Lien de la page')
                            ->prefix('/produit/')
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true),
                        Grid::make(['default' => 1, 'sm' => 2])->schema([
                            Select::make('category_id')
                                ->label('Catégorie')
                                ->relationship('category', 'name')
                                ->required()
                                ->preload(),
                            Select::make('events')
                                ->label('Occasions')
                                ->relationship('events', 'name')
                                ->multiple()
                                ->preload()
                                ->helperText('Pour les filtres « anniversaire », « mariage »…'),
                        ]),
                        TextInput::make('short_description')
                            ->label('Accroche')
                            ->maxLength(255)
                            ->helperText('Une phrase, affichée dans les listes et lors des partages WhatsApp / Facebook.'),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(5),
                    ]),

                    Section::make('Photos')
                        ->description('La première photo est la photo principale. Elles sont automatiquement allégées (WebP).')
                        ->schema([
                            Repeater::make('images')
                                ->hiddenLabel()
                                ->relationship()
                                ->orderColumn('position')
                                ->reorderable()
                                ->grid(['default' => 2, 'md' => 3])
                                ->addActionLabel('Ajouter une photo')
                                ->defaultItems(0)
                                ->schema([
                                    FileUpload::make('path')
                                        ->hiddenLabel()
                                        ->image()
                                        ->disk('public')
                                        ->directory('products')
                                        ->maxSize(config('shop.images.max_upload_kb'))
                                        ->required(),
                                    TextInput::make('alt')
                                        ->hiddenLabel()
                                        ->placeholder('Description de la photo'),
                                ]),
                        ]),

                    Section::make('Tailles et prix')
                        ->description('Laissez vide si le produit a un prix unique.')
                        ->schema([
                            TextInput::make('base_price')
                                ->label('Prix de base / « à partir de »')
                                ->numeric()
                                ->minValue(0)
                                ->suffix('FCFA')
                                ->required(),
                            Repeater::make('variants')
                                ->label('Tailles / nombre de parts')
                                ->relationship()
                                ->orderColumn('position')
                                ->reorderable()
                                ->defaultItems(0)
                                ->addActionLabel('Ajouter une taille')
                                ->columns(['default' => 2, 'sm' => 4])
                                ->itemLabel(fn (array $state) => $state['label'] ?? null)
                                ->schema([
                                    TextInput::make('label')->label('Libellé')->placeholder('10 parts')->required()->columnSpan(['default' => 2, 'sm' => 1]),
                                    TextInput::make('servings')->label('Parts')->numeric()->minValue(1),
                                    TextInput::make('price')->label('Prix')->numeric()->minValue(0)->suffix('F')->required(),
                                    Toggle::make('is_active')->label('Proposée')->default(true)->inline(false),
                                ]),
                        ]),

                    Section::make('Personnalisation')
                        ->schema([
                            Toggle::make('is_customizable')
                                ->label('Gâteau personnalisable (texte, thème)')
                                ->helperText('Une commande contenant ce produit exige un acompte.')
                                ->live(),
                            Toggle::make('allows_inspiration_photo')
                                ->label('Le client peut joindre une photo d’inspiration')
                                ->visible(fn (Get $get) => $get('is_customizable')),
                            CheckboxList::make('optionGroups')
                                ->label('Options proposées')
                                ->relationship('optionGroups', 'name')
                                ->columns(2)
                                ->helperText('Parfums, garnitures… gérés dans « Options de personnalisation ».'),
                        ]),
                ]),

                Grid::make(1)->schema([
                    Section::make('Visibilité')->schema([
                        Toggle::make('is_visible')->label('Visible sur le site')->default(true),
                        Toggle::make('is_featured')->label('Mettre en avant (accueil)'),
                        Select::make('availability')
                            ->label('Disponibilité')
                            ->options(ProductAvailability::class)
                            ->default(ProductAvailability::OnOrder)
                            ->required(),
                        TextInput::make('min_lead_hours')
                            ->label('Délai minimum de commande')
                            ->numeric()
                            ->minValue(0)
                            ->suffix('heures')
                            ->default(24)
                            ->required()
                            ->helperText('48 = 2 jours, 72 = 3 jours, 168 = 1 semaine.'),
                        TextInput::make('position')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->default(0),
                    ]),

                    Section::make('Référencement Google')
                        ->collapsed()
                        ->schema([
                            TextInput::make('seo_title')->label('Titre')->maxLength(70)
                                ->placeholder('Ex. : Gâteau d’anniversaire personnalisé à Akassato'),
                            Textarea::make('seo_description')->label('Description')->maxLength(300)->rows(3),
                        ]),
                ]),
            ]);
    }
}
