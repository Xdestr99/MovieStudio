<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Screening extends Model
{
    protected $fillable = ['event_id', 'starts_at', 'capacity', 'price'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'price' => 'decimal:2',
            'capacity' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Nuove proiezioni: capienza presa dalle impostazioni (sala da 55 posti)
        static::creating(function (Screening $screening) {
            if (! $screening->capacity) {
                $screening->capacity = Setting::current()->hall_seats;
            }
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }

    /** Prezzo effettivo: quello della proiezione se impostato, altrimenti quello dell'evento. */
    public function effectivePrice(): float
    {
        return (float) ($this->price ?? $this->event->price);
    }

    /** Posti ancora disponibili (usa bookings_sum_seats se caricato con withSum). */
    public function seatsLeft(): int
    {
        $booked = $this->bookings_sum_seats ?? $this->bookings()->sum('seats');

        return max(0, $this->capacity - (int) $booked);
    }
}
