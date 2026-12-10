<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Screening;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class SiteController extends Controller
{
    /** Home: film in sala, ordinati per prossima proiezione. */
    public function home(): View
    {
        $screenings = $this->upcoming(days: 60);

        $nowShowing = $screenings
            ->groupBy('event_id')
            ->map(fn (Collection $list) => ['event' => $list->first()->event, 'screenings' => $list])
            ->values();

        return view('site.home', ['nowShowing' => $nowShowing]);
    }

    /** Programmazione giorno per giorno dei prossimi 30 giorni. */
    public function schedule(): View
    {
        $days = $this->upcoming(days: 30)
            ->groupBy(fn (Screening $s) => $s->starts_at->toDateString())
            ->map(fn (Collection $list) => $list->groupBy('event_id'));

        return view('site.schedule', ['days' => $days]);
    }

    /** Scheda del film con tutti gli orari futuri. */
    public function film(Event $event): View
    {
        abort_unless($event->is_published, 404);

        $days = $event->upcomingScreenings()
            ->withSum('bookings', 'seats')
            ->get()
            ->each->setRelation('event', $event)
            ->groupBy(fn (Screening $s) => $s->starts_at->toDateString());

        return view('site.film', ['event' => $event, 'days' => $days]);
    }

    public function info(): View
    {
        return view('site.info');
    }

    /** Proiezioni future di film pubblicati. */
    private function upcoming(int $days): Collection
    {
        return Screening::query()
            ->upcoming()
            ->where('starts_at', '<=', now()->addDays($days))
            ->whereHas('event', fn ($q) => $q->published())
            ->with('event')
            ->withSum('bookings', 'seats')
            ->get();
    }
}
