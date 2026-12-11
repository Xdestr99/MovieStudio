<?php

namespace App\Filament\Resources\Events\Tables;

use App\Models\Event;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withCount(['screenings as upcoming_count' => fn (Builder $q) => $q->where('starts_at', '>=', now())])
                ->withMin(['screenings as next_screening' => fn (Builder $q) => $q->where('starts_at', '>=', now())], 'starts_at'))
            ->defaultSort('updated_at', 'desc')
            ->columns([
                ImageColumn::make('poster_path')
                    ->label('')
                    ->disk('uploads')
                    ->imageHeight(64)
                    ->width(48),
                TextColumn::make('title')
                    ->label('Titolo')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Event $record) => $record->metaLine()),
                TextColumn::make('next_screening')
                    ->label('Prossima proiezione')
                    ->dateTime('D d/m H:i')
                    ->placeholder('Nessuna')
                    ->sortable(),
                TextColumn::make('upcoming_count')
                    ->label('Proiezioni future')
                    ->badge()
                    ->color(fn (int $state) => $state > 0 ? 'success' : 'gray'),
                TextColumn::make('price')
                    ->label('Prezzo')
                    ->money('EUR', locale: 'it')
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label('Pubblicato'),
            ])
            ->filters([
                TernaryFilter::make('is_published')->label('Pubblicato'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Vedi sul sito')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Event $record) => route('film.show', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (Event $record) => $record->is_published),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Nessun film inserito')
            ->emptyStateDescription('Clicca su "Nuovo film / evento" per aggiungere il primo.');
    }
}
