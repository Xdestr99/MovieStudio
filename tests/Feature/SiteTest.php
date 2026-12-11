<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    private function film(array $attrs = []): Event
    {
        return Event::create($attrs + ['title' => 'Il faro del nord', 'price' => 7, 'is_published' => true]);
    }

    public function test_pagine_pubbliche_rispondono(): void
    {
        $event = $this->film();
        $event->screenings()->create(['starts_at' => now()->addDay()->setTime(21, 0)]);

        $this->get('/')->assertOk()->assertSee('Il faro del nord')->assertSee('21:00');
        $this->get('/programmazione')->assertOk()->assertSee('Il faro del nord');
        $this->get('/film/il-faro-del-nord')->assertOk()->assertSee('7,00');
        $this->get('/info')->assertOk()->assertSee('55 posti');
    }

    public function test_film_non_pubblicato_non_visibile(): void
    {
        $event = $this->film(['is_published' => false]);
        $event->screenings()->create(['starts_at' => now()->addDay()]);

        $this->get('/')->assertOk()->assertDontSee('Il faro del nord');
        $this->get('/film/'.$event->slug)->assertNotFound();
    }

    public function test_le_proiezioni_passate_non_compaiono(): void
    {
        $this->film()->screenings()->create(['starts_at' => now()->subDay()]);

        $this->get('/programmazione')->assertOk()->assertSee('Nessuna proiezione in programma');
    }

    public function test_slug_unico_e_capienza_predefinita(): void
    {
        $a = $this->film();
        $b = $this->film();
        $this->assertSame('il-faro-del-nord', $a->slug);
        $this->assertSame('il-faro-del-nord-2', $b->slug);

        $screening = $a->screenings()->create(['starts_at' => now()->addDay()]);
        $this->assertSame(Setting::current()->hall_seats, $screening->capacity);
        $this->assertSame(55, $screening->capacity);
    }

    public function test_posti_rimasti_e_prezzo_effettivo(): void
    {
        $screening = $this->film()->screenings()->create(['starts_at' => now()->addDay()]);
        Booking::create(['screening_id' => $screening->id, 'name' => 'Mario', 'seats' => 5]);

        $this->assertSame(50, $screening->fresh()->seatsLeft());
        $this->assertSame(7.0, $screening->effectivePrice());

        $screening->update(['price' => 4.5]);
        $this->assertSame(4.5, $screening->fresh()->effectivePrice());
    }

    public function test_pannello_richiede_accesso(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create())->get('/admin')->assertOk();
        $this->actingAs(User::factory()->create())->get('/admin/events')->assertOk();
        $this->actingAs(User::factory()->create())->get('/admin/info-cinema')->assertOk();
    }
}
