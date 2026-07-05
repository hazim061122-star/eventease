<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->filled('start')
            ? Carbon::parse($request->start)->startOfDay()
            : Carbon::today();

        // Build a 7-day window
        $days = collect(range(0, 6))->map(fn ($i) => $startDate->copy()->addDays($i));

        $venues = ['Grand Ballroom', 'Ballroom 1', 'Ballroom 2', 'Meeting Room 1', 'Meeting Room 2'];

        $firstDay = $days->first()->toDateString();
        $lastDay  = $days->last()->toDateString();

        $events = Event::whereBetween('event_date', [$firstDay, $lastDay])
            ->where('status', '!=', 'Cancelled')
            ->get()
            ->groupBy(function ($e) {
                // event_date is cast as Carbon date — format it to a plain Y-m-d string
                return $e->venue . '|' . $e->event_date->format('Y-m-d');
            });

        return view('calendar.index', compact('days', 'venues', 'events', 'startDate'));
    }
}
