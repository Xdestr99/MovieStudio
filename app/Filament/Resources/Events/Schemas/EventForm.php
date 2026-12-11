<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Film / evento')
                        ->schema([
                            TextInput::make('title')
                                ->label('Titolo')
                                ->required()
                                ->maxLength(150),
                            Textarea::make('description')
                                ->label('Breve descrizione')
                                ->rows(6)
                                ->maxLength(3000),
                            Grid::make(3)->schema([
                                TextInput::make('director')->label('Regia')->maxLength(100),
                                TextInput::make('genre')->label('Genere')->placeholder('Commedia, Drammatico…')->maxLength(60),
                                TextInput::make('duration_minutes')->label('Durata')->numeric()->integer()->minValue(1)->maxValue(600)->suffix('min'),
                            ]),
                        ]),
                    Section::make('Prezzo')
                        ->columns(2)
                        ->schema([
                            TextInput::make('price')
                                ->label('Prezzo biglietto')
                                ->numeric()
                                ->minValue(0)
                                ->step(0.5)
                                ->default(0)
                                ->prefix('€')
                                ->required()
                                ->helperText('Metti 0 per ingresso libero.'),
                            TextInput::make('price_note')
                                ->label('Nota sul prezzo')
                                ->placeholder('Es. Ridotto under 14: 5 €')
                                ->maxLength(150),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Locandina')
                        ->schema([
                            FileUpload::make('poster_path')
                                ->hiddenLabel()
                                ->disk('uploads')
                                ->directory('locandine')
                                ->visibility('public')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatioOptions(['2:3', null])
                                ->maxSize(6144)
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                ->helperText('JPG, PNG o WebP, massimo 6 MB. Formato verticale consigliato (2:3).'),
                        ]),
                    Section::make('Visibilità')
                        ->schema([
                            Toggle::make('is_published')
                                ->label('Pubblicato sul sito')
                                ->default(true)
                                ->helperText('Se disattivato, il film non compare sul sito pubblico.'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
