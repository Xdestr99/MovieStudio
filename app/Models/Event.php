<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'poster_path', 'director', 'genre',
        'duration_minutes', 'price', 'price_note', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_published' => 'boolean',
            'duration_minutes' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Slug automatico dal titolo, usato negli indirizzi /film/titolo-del-film
        static::saving(function (Event $event) {
            if (blank($event->slug) || $event->isDirty('title')) {
                $base = Str::slug($event->title) ?: 'evento';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($event->getKey())->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $event->slug = $slug;
            }
        });

        // Elimina la locandina dal disco quando cambia o quando l'evento viene cancellato
        static::updated(function (Event $event) {
            if ($event->wasChanged('poster_path') && $old = $event->getOriginal('poster_path')) {
                Storage::disk('uploads')->delete($old);
            }
        });
        static::deleted(function (Event $event) {
            if ($event->poster_path) {
                Storage::disk('uploads')->delete($event->poster_path);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class)->orderBy('starts_at');
    }

    public function upcomingScreenings(): HasMany
    {
        return $this->screenings()->where('starts_at', '>=', now());
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function posterUrl(): ?string
    {
        return $this->poster_path ? Storage::disk('uploads')->url($this->poster_path) : null;
    }

    public function metaLine(): string
    {
        return collect([
            $this->genre,
            $this->duration_minutes ? "{$this->duration_minutes} min" : null,
        ])->filter()->implode(' · ');
    }
}
