@extends('layouts.site', ['title' => 'Programmazione'])

@section('content')
    <div class="container section">
        <h1 class="page-title">Programmazione</h1>
        <p class="muted">Orari dei prossimi 30 giorni. Sala unica da {{ $settings->hall_seats }} posti.</p>

        @forelse ($days as $date => $films)
            <section class="day">
                <h2 class="day-title">{{ ucfirst(\Illuminate\Support\Carbon::parse($date)->isoFormat('dddd D MMMM')) }}</h2>
                @foreach ($films as $screenings)
                    @php($event = $screenings->first()->event)
                    <article class="row-card">
                        <a href="{{ route('film.show', $event) }}" class="row-poster"><x-poster :event="$event" /></a>
                        <div class="row-body">
                            <h3 class="row-title"><a href="{{ route('film.show', $event) }}">{{ $event->title }}</a></h3>
                            <p class="meta">
                                {{ collect([$event->metaLine() ?: null, $event->price > 0 ? \Illuminate\Support\Number::currency($event->price, 'EUR', 'it') : 'Ingresso libero'])->filter()->implode(' · ') }}
                            </p>
                            <div class="chips">
                                @foreach ($screenings as $screening)
                                    <x-screening-chip :screening="$screening" :show-price="true" />
                                @endforeach
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        @empty
            <p class="empty">Nessuna proiezione in programma al momento.</p>
        @endforelse
    </div>
@endsection
