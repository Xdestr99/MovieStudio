<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Events\EventResource;
use App\Models\Screening;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Dashboard: le prossime proiezioni di tutti i film. */
class UpcomingScreenings extends TableWidget
{
    protected static ?string $heading = 'Prossime proiezioni';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Screening::query()->upcoming()->with('event')->withSum('bookings', 'seats'))
            ->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('starts_at')->label('Quando')->dateTime('l d/m, H:i'),
                ImageColumn::make('event.poster_path')->label('')->disk('uploads')->imageHeight(40),
                TextColumn::make('event.title')->label('Film')->weight('bold'),
                TextColumn::make('price')->label('Prezzo')
                    ->state(fn (Screening $record) => $record->effectivePrice())
                    ->money('EUR', locale: 'it'),
                TextColumn::make('seats')->label('Posti liberi')
                    ->state(fn (Screening $record) => $record->seatsLeft().' / '.$record->capacity),
            ])
            ->recordUrl(fn (Screening $record) => EventResource::getUrl('edit', ['record' => $record->event_id]))
            ->emptyStateHeading('Nessuna proiezione in programma');
    }
}
