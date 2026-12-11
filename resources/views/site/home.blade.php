@extends('layouts.site')

@section('content')
    @php($featured = $nowShowing->first())

    <section class="hero">
        <div class="container hero-inner">
            <div>
                <p class="eyebrow">Cinema · Sala unica da {{ $settings->hall_seats }} posti</p>
                <h1 class="hero-title">{{ $settings->cinema_name }}</h1>
                @if ($settings->tagline)
                    <p class="hero-text">{{ $settings->tagline }}</p>
                @endif
                <div class="hero-actions">
                    <a href="{{ route('schedule') }}" class="btn btn-primary">Vedi la programmazione</a>
                    <a href="{{ route('info') }}" class="btn btn-ghost">Come raggiungerci</a>
                </div>
            </div>

            @if ($featured)
                <a href="{{ route('film.show', $featured['event']) }}" class="featured">
                    <p class="eyebrow muted">Prossimo spettacolo</p>
                    <div class="featured-frame"><x-poster :event="$featured['event']" /></div>
                    <p class="featured-title">{{ $featured['event']->title }}</p>
                    <p class="gold">{{ ucfirst($featured['screenings']->first()->starts_at->isoFormat('ddd D MMM, HH:mm')) }}</p>
                </a>
            @endif
        </div>
    </section>

    <div class="filmstrip" aria-hidden="true"></div>

    <section class="container section">
        <div class="section-head">
            <h2 class="section-title">In sala</h2>
            <a href="{{ route('schedule') }}" class="link-gold">Tutti gli orari →</a>
        </div>

        @if ($nowShowing->isEmpty())
            <p class="empty">La nuova programmazione sarà pubblicata a breve. Seguici su Instagram per non perdere le novità!</p>
        @else
            <div class="cards">
                @foreach ($nowShowing as $item)
                    @php($event = $item['event'])
                    @php($firstDay = $item['screenings']->first()->starts_at->toDateString())
                    <article class="card">
                        <a href="{{ route('film.show', $event) }}"><x-poster :event="$event" /></a>
                        <div class="card-body">
                            <h3 class="card-title"><a href="{{ route('film.show', $event) }}">{{ $event->title }}</a></h3>
                            @if ($event->metaLine())
                                <p class="meta">{{ $event->metaLine() }}</p>
                            @endif
                            @if ($event->description)
                                <p class="card-text">{{ $event->description }}</p>
                            @endif
                            <div class="card-foot">
                                <p class="day-label">{{ ucfirst($item['screenings']->first()->starts_at->isoFormat('dddd D MMMM')) }}</p>
                                <div class="chips">
                                    @foreach ($item['screenings']->filter(fn ($s) => $s->starts_at->toDateString() === $firstDay)->take(4) as $screening)
                                        <x-screening-chip :screening="$screening" />
                                    @endforeach
                                </div>
                                <div class="card-row">
                                    <span class="muted">
                                        {{ $event->price > 0 ? 'Biglietto '.\Illuminate\Support\Number::currency($event->price, 'EUR', 'it') : 'Ingresso libero' }}
                                    </span>
                                    <a href="{{ route('film.show', $event) }}" class="link-gold">Scheda e orari →</a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
