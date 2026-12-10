<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Informazioni del cinema (una sola riga nel database). */
class Setting extends Model
{
    protected $fillable = [
        'cinema_name', 'tagline', 'about_text', 'address', 'city', 'phone',
        'email', 'instagram_url', 'hall_seats', 'show_seats_left',
    ];

    protected function casts(): array
    {
        return [
            'hall_seats' => 'integer',
            'show_seats_left' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'cinema_name' => 'Movie Studio',
            'tagline' => 'Il tuo cinema: una sala, tante emozioni.',
            'instagram_url' => 'https://www.instagram.com/movie_studio_78/',
            'hall_seats' => 55,
        ]);
    }

    public function fullAddress(): string
    {
        return collect([$this->address, $this->city])->filter()->implode(', ');
    }
}
