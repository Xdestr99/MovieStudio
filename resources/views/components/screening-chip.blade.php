@props(['screening', 'showPrice' => false])
@php($soldOut = $screening->seatsLeft() === 0)
<span @class(['chip', 'chip-soldout' => $soldOut])>
    <span class="chip-time">{{ $screening->starts_at->format('H:i') }}</span>
    @if ($showPrice && $screening->price !== null)
        <span class="chip-sub">{{ \Illuminate\Support\Number::currency($screening->effectivePrice(), 'EUR', 'it') }}</span>
    @endif
    @if ($settings->show_seats_left)
        <span class="chip-sub">{{ $soldOut ? 'Esaurito' : $screening->seatsLeft().' posti' }}</span>
    @endif
</span>
