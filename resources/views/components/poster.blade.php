@props(['event', 'class' => ''])
@if ($event->posterUrl())
    <img src="{{ $event->posterUrl() }}" alt="Locandina di {{ $event->title }}" class="poster {{ $class }}" loading="lazy">
@else
    <div class="poster poster-placeholder {{ $class }}" role="img" aria-label="Locandina non disponibile per {{ $event->title }}">
        <span class="poster-placeholder-mark">MS</span>
        <span class="poster-placeholder-text">Locandina in arrivo</span>
    </div>
@endif
