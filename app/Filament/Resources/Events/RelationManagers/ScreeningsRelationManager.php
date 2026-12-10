<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\Screening;
use App\Models\Setting;
use Carbon\CarbonPeriod;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/** Orari delle proiezioni, gestiti dentro la scheda del film. */
class ScreeningsRelationManager extends RelationManager
{
    protected static string $relationship = 'screenings';

    protected static ?string $title = 'Orari delle proiezioni';

    protected static ?string $modelLabel = 'proiezione';

    protected static ?string $pluralModelLabel = 'proiezioni';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DateTimePicker::make('starts_at')
                    ->label('Data e ora')
                    ->required()
                    ->seconds(false)
                    ->native(false)
                    ->displayFormat('d/m/Y H:i')
                    ->minutesStep(5),
                TextInput::make('price')
                    ->label('Prezzo speciale (facoltativo)')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('€')
                    ->helperText('Lascia vuoto per usare il prezzo del film.'),
                TextInput::make('capacity')
                    ->label('Posti disponibili')
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->default(fn () => Setting::current()->hall_seats)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at')
            ->modifyQueryUsing(fn (Builder $query) => $query->withSum('bookings', 'seats'))
            ->columns([
                TextColumn::make('starts_at')
                    ->label('Data e ora')
                    ->dateTime('l d F Y, H:i')
                    ->sortable()
                    ->color(fn (Screening $record) => $record->starts_at->isPast() ? 'gray' : null),
                TextColumn::make('price')
                    ->label('Prezzo')
                    ->state(fn (Screening $record) => $record->effectivePrice())
                    ->money('EUR', locale: 'it')
                    ->description(fn (Screening $record) => $record->price !== null ? 'prezzo speciale' : null),
                TextColumn::make('seats')
                    ->label('Posti liberi')
                    ->state(fn (Screening $record) => $record->seatsLeft().' / '.$record->capacity),
            ])
            ->filters([
                TernaryFilter::make('upcoming')
                    ->label('Periodo')
                    ->placeholder('Tutte')
                    ->trueLabel('Solo future')
                    ->falseLabel('Solo passate')
                    ->default(true)
                    ->queries(
                        true: fn (Builder $q) => $q->where('starts_at', '>=', now()),
                        false: fn (Builder $q) => $q->where('starts_at', '<', now()),
                        blank: fn (Builder $q) => $q,
                    ),
            ])
            ->headerActions([
                $this->addManyAction(),
                CreateAction::make()->label('Aggiungi singola proiezione'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Nessuna proiezione')
            ->emptyStateDescription('Usa "Aggiungi orari" per inserire più giorni e orari in un colpo solo.');
    }

    /** Aggiunge in un colpo più proiezioni: ogni giorno del periodo × ogni orario. */
    protected function addManyAction(): Action
    {
        return Action::make('addMany')
            ->label('Aggiungi orari')
            ->icon('heroicon-o-calendar-days')
            ->modalHeading('Aggiungi orari')
            ->modalDescription('Scegli il periodo e gli orari: verrà creata una proiezione per ogni giorno e orario.')
            ->modalSubmitActionLabel('Crea proiezioni')
            ->schema([
                Grid::make(2)->schema([
                    DatePicker::make('from')
                        ->label('Dal giorno')
                        ->required()
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->default(today()),
                    DatePicker::make('to')
                        ->label('Al giorno (compreso)')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->afterOrEqual('from')
                        ->helperText('Lascia vuoto per un solo giorno.'),
                ]),
                TagsInput::make('times')
                    ->label('Orari')
                    ->placeholder('Es. 18:30 poi premi Invio')
                    ->suggestions(['16:00', '17:30', '18:30', '20:30', '21:00', '21:30'])
                    ->required()
                    ->nestedRecursiveRules(['regex:/^([01]?\d|2[0-3])[:.][0-5]\d$/'])
                    ->helperText('Formato 24 ore, es. 18:30 e 21:00.'),
                TextInput::make('price')
                    ->label('Prezzo speciale (facoltativo)')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('€')
                    ->helperText('Lascia vuoto per usare il prezzo del film.'),
            ])
            ->action(function (array $data): void {
                $event = $this->getOwnerRecord();
                $from = Carbon::parse($data['from'])->startOfDay();
                $to = filled($data['to'] ?? null) ? Carbon::parse($data['to'])->startOfDay() : $from->copy();

                $created = 0;
                $skipped = 0;
                foreach (CarbonPeriod::create($from, $to) as $day) {
                    foreach ($data['times'] as $time) {
                        [$h, $m] = preg_split('/[:.]/', $time);
                        $startsAt = $day->copy()->setTime((int) $h, (int) $m);

                        if ($event->screenings()->where('starts_at', $startsAt)->exists()) {
                            $skipped++;

                            continue;
                        }

                        $event->screenings()->create([
                            'starts_at' => $startsAt,
                            'price' => filled($data['price'] ?? null) ? $data['price'] : null,
                        ]);
                        $created++;
                    }
                }

                Notification::make()
                    ->title("Create {$created} proiezioni")
                    ->body($skipped ? "{$skipped} già presenti sono state saltate." : null)
                    ->success()
                    ->send();
            });
    }
}
