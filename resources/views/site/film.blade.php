@extends('layouts.site', ['title' => $event->title, 'description' => \Illuminate\Support\Str::limit($event->description, 155)])

@section('content')
    <div class="container section">
        <a href="{{ route('schedule') }}" class="back">← Programmazione</a>

        <div class="film">
            <x-poster :event="$event" class="poster-glow" />
            <div>
                <h1 class="film-title">{{ $event->title }}</h1>
                <dl class="film-meta">
                    @if ($event->director)<div><dt>Regia</dt><dd>{{ $event->director }}</dd></div>@endif
                    @if ($event->genre)<div><dt>Genere</dt><dd>{{ $event->genre }}</dd></div>@endif
                    @if ($event->duration_minutes)<div><dt>Durata</dt><dd>{{ $event->duration_minutes }} min</dd></div>@endif
                </dl>

                @if ($event->description)
                    <p class="film-text">{!! nl2br(e($event->description)) !!}</p>
                @endif

                <div class="price-box">
                    <p class="muted small">Biglietto</p>
                    <p class="price">{{ $event->price > 0 ? \Illuminate\Support\Number::currency($event->price, 'EUR', 'it') : 'Ingresso libero' }}</p>
                    @if ($event->price_note)
                        <p class="muted small">{{ $event->price_note }}</p>
                    @endif
                </div>

                <h2 class="section-title small-title">Orari</h2>
                @forelse ($days as $date => $screenings)
                    <div class="film-day">
                        <p class="day-label">{{ ucfirst(\Illuminate\Support\Carbon::parse($date)->isoFormat('dddd D MMMM')) }}</p>
                        <div class="chips">
                            @foreach ($screenings as $screening)
                                <x-screening-chip :screening="$screening" :show-price="true" />
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="muted">Nessuna proiezione futura in programma.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
