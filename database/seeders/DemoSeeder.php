<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Dati di esempio per l'ambiente di test (film inventati, senza locandine).
 * Uso: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        Setting::current()->update([
            'tagline' => 'Il cinema sotto casa: una sala da 55 posti, film scelti con cura e serate speciali.',
            'about_text' => "Movie Studio è una piccola sala cinematografica dove ogni proiezione è un appuntamento.\nProgrammiamo prime visioni, rassegne e serate evento.",
            'address' => 'Via del Cinema 78',
            'city' => 'Città (XX)',
            'phone' => '000 000 0000',
            'email' => 'info@moviestudio.test',
        ]);

        $films = [
            ['title' => 'Il faro del nord', 'genre' => 'Drammatico', 'director' => 'Anna Ferri', 'duration_minutes' => 112, 'price' => 7.00, 'price_note' => 'Ridotto under 14 e over 65: 5 €',
                'description' => 'Un guardiano del faro e una giovane biologa marina affrontano un inverno che cambierà le loro vite.', 'times' => ['18:30', '21:15']],
            ['title' => 'Avventura nel bosco incantato', 'genre' => 'Animazione', 'director' => 'Luca Bassi', 'duration_minutes' => 92, 'price' => 6.00, 'price_note' => 'Bambini sotto i 4 anni gratis',
                'description' => 'Tre amici scoprono un bosco dove gli alberi parlano. Un film per tutta la famiglia.', 'times' => ['16:00']],
            ['title' => 'Serata speciale: concerto al cinema', 'genre' => 'Evento', 'director' => null, 'duration_minutes' => 140, 'price' => 12.00, 'price_note' => 'Posto unico',
                'description' => 'Una serata unica con la proiezione del concerto dal vivo in alta definizione.', 'times' => ['21:00'], 'days' => [5]],
        ];

        foreach ($films as $data) {
            $times = $data['times'];
            $days = $data['days'] ?? [0, 1, 2, 3, 4, 6];
            unset($data['times'], $data['days']);

            $event = Event::query()->updateOrCreate(['title' => $data['title']], $data + ['is_published' => true]);
            $event->screenings()->delete();

            foreach ($days as $offset) {
                foreach ($times as $time) {
                    [$h, $m] = explode(':', $time);
                    $event->screenings()->create(['starts_at' => today()->addDays($offset)->setTime((int) $h, (int) $m)]);
                }
            }
        }
    }
}
