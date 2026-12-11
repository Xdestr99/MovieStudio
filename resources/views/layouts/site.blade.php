<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ $settings->cinema_name }}</title>
    <meta name="description" content="{{ $description ?? 'Programmazione, orari e informazioni del cinema '.$settings->cinema_name.'.' }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">MS</span>
                <span class="brand-name">{{ $settings->cinema_name }}</span>
            </a>
            <nav class="nav">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
                <a href="{{ route('schedule') }}" @class(['active' => request()->routeIs('schedule', 'film.show')])>Programmazione</a>
                <a href="{{ route('info') }}" @class(['active' => request()->routeIs('info')])>Info e contatti</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <div class="filmstrip" aria-hidden="true" style="margin-top: 64px"></div>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <p class="footer-title">{{ $settings->cinema_name }}</p>
                @if ($settings->fullAddress())
                    <p>{{ $settings->fullAddress() }}</p>
                @endif
                <p>Sala unica da {{ $settings->hall_seats }} posti</p>
            </div>
            <div>
                @if ($settings->phone)
                    <p>Tel. <a href="tel:{{ preg_replace('/\s+/', '', $settings->phone) }}">{{ $settings->phone }}</a></p>
                @endif
                @if ($settings->email)
                    <p><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></p>
                @endif
                @if ($settings->instagram_url)
                    <p><a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener">Seguici su Instagram</a></p>
                @endif
            </div>
            <div class="footer-right">
                <a href="{{ route('schedule') }}">Programmazione</a> · <a href="{{ route('info') }}">Info</a>
                <p class="small">© {{ now()->year }} {{ $settings->cinema_name }}</p>
            </div>
        </div>
    </footer>
</body>
</html>
