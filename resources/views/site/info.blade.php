@extends('layouts.site', ['title' => 'Info e contatti'])

@section('content')
    @php($address = $settings->fullAddress())
    <div class="container section narrow">
        <h1 class="page-title">Info e contatti</h1>

        @if ($settings->about_text)
            <p class="film-text">{!! nl2br(e($settings->about_text)) !!}</p>
        @endif

        <div class="info-grid">
            <div class="box">
                <h2 class="box-title">La sala</h2>
                <p class="big">{{ $settings->hall_seats }} posti</p>
                <p class="muted small">Una sola sala, per un'esperienza raccolta.</p>
            </div>
            <div class="box">
                <h2 class="box-title">Dove siamo</h2>
                <p>{{ $address ?: 'Indirizzo in arrivo' }}</p>
                @if ($address)
                    <a class="link-gold small" target="_blank" rel="noopener"
                       href="https://www.google.com/maps/search/?api=1&query={{ urlencode($settings->cinema_name.', '.$address) }}">Apri in Google Maps →</a>
                @endif
            </div>
            <div class="box wide">
                <h2 class="box-title">Contatti</h2>
                <ul class="contacts">
                    @if ($settings->phone)<li>Telefono: <a href="tel:{{ preg_replace('/\s+/', '', $settings->phone) }}">{{ $settings->phone }}</a></li>@endif
                    @if ($settings->email)<li>Email: <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></li>@endif
                    @if ($settings->instagram_url)<li>Instagram: <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener">{{ preg_replace('#^https?://(www\.)?#', '', $settings->instagram_url) }}</a></li>@endif
                    @if (! $settings->phone && ! $settings->email && ! $settings->instagram_url)<li class="muted">Contatti in arrivo.</li>@endif
                </ul>
            </div>
        </div>
    </div>
@endsection
