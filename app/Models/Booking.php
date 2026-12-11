<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Prenotazione posti: predisposta per una fase futura del progetto. */
class Booking extends Model
{
    protected $fillable = ['screening_id', 'name', 'email', 'phone', 'seats'];

    protected function casts(): array
    {
        return ['seats' => 'integer'];
    }

    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }
}
