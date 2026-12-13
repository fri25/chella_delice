<?php

namespace App\Filament\Pages;

use App\Services\Settings\Settings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** Réglages modifiables par la pâtissière (stockés dans la table settings). */
class ManageSettings extends Page
{
    private const KEYS = ['deposit_rate', 'pay_on_pickup_max', 'daily_capacity', 'unpaid_expiry_hours', 'closed_weekdays', 'opening_hours'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Boutique';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Réglages';

    protected static ?string $title = 'Réglages de la boutique';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(Settings $settings): void
    {
        $this->form->fill(collect(self::KEYS)->mapWithKeys(fn ($key) => [$key => $settings->get($key)])->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Paiement')
                    ->columns(['default' => 1, 'md' => 3])
                    ->schema([
                        TextInput::make('deposit_rate')
                            ->label('Acompte demandé')
                            ->numeric()->minValue(0)->maxValue(100)->suffix('%')->required(),
                        TextInput::make('pay_on_pickup_max')
                            ->label('« Payer au retrait » jusqu’à')
                            ->numeric()->minValue(0)->suffix('FCFA')->required()
                            ->helperText('Au-delà (ou pour un gâteau sur mesure), l’acompte est obligatoire.'),
                        TextInput::make('unpaid_expiry_hours')
                            ->label('Annuler les commandes non payées après')
                            ->numeric()->minValue(1)->suffix('heures')->required(),
                    ]),
                Section::make('Planning')
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        TextInput::make('daily_capacity')
                            ->label('Commandes maximum par jour')
                            ->numeric()->minValue(1)->required()
                            ->helperText('Au-delà, le jour devient indisponible sur le site.'),
                        CheckboxList::make('closed_weekdays')
                            ->label('Jours de fermeture chaque semaine')
                            ->options([1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche'])
                            ->columns(2),
                        Textarea::make('opening_hours')
                            ->label('Horaires affichés sur la page contact')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Enregistrer')->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(Settings $settings): void
    {
        $data = $this->form->getState();

        foreach (self::KEYS as $key) {
            $value = $data[$key] ?? null;
            $settings->set($key, $key === 'closed_weekdays' ? array_map('intval', (array) $value) : (is_numeric($value) ? (int) $value : $value));
        }

        Notification::make()->success()->title('Réglages enregistrés')->send();
    }
}
