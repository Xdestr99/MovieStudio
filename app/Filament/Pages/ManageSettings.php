<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** Pagina "Info cinema": nome, indirizzo, contatti e opzioni del sito. */
class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Info cinema';

    protected static ?string $title = 'Informazioni del cinema';

    protected static ?string $slug = 'info-cinema';

    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Il cinema')
                    ->columns(2)
                    ->schema([
                        TextInput::make('cinema_name')->label('Nome del cinema')->required()->maxLength(100),
                        TextInput::make('hall_seats')->label('Posti in sala')->numeric()->integer()->minValue(1)->maxValue(1000)->required()
                            ->helperText('Usato come capienza predefinita delle nuove proiezioni.'),
                        TextInput::make('tagline')->label('Frase di benvenuto')->maxLength(160)->columnSpanFull()
                            ->helperText('Compare in alto nella home page.'),
                        Textarea::make('about_text')->label('Chi siamo')->rows(5)->columnSpanFull()
                            ->helperText('Testo mostrato nella pagina Info e contatti.'),
                    ]),
                Section::make('Dove siamo e contatti')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')->label('Indirizzo')->placeholder('Via Roma 1')->maxLength(150),
                        TextInput::make('city')->label('Città')->placeholder('00100 Roma (RM)')->maxLength(100),
                        TextInput::make('phone')->label('Telefono')->tel()->maxLength(40),
                        TextInput::make('email')->label('Email')->email()->maxLength(150),
                        TextInput::make('instagram_url')->label('Pagina Instagram')->url()->maxLength(200)->columnSpanFull(),
                    ]),
                Section::make('Opzioni del sito')
                    ->schema([
                        Toggle::make('show_seats_left')->label('Mostra i posti disponibili accanto agli orari')
                            ->helperText('Da attivare quando saranno disponibili le prenotazioni.'),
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
                        Action::make('save')->label('Salva')->submit('save')->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        Setting::current()->update($this->form->getState());

        Notification::make()->title('Informazioni salvate')->success()->send();
    }
}
