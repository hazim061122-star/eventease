<?php

namespace App\Http\Controllers;

use App\Models\Beo;
use App\Models\Client;
use App\Models\DepartmentReadiness;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isCustomer()) {
            $events = Event::with('client')
                ->whereHas('client', fn ($query) => $query->where('user_id', $user->id))
                ->orderByDesc('event_date')
                ->get();

            return view('customer.dashboard', compact('user', 'events'));
        }

        $stats = [
            'events'       => Event::count(),
            'beos'         => Beo::count(),
            'today_events' => Event::whereDate('event_date', today())->count(),
            'reports'      => Report::count(),
            'clients'      => Client::whereHas('events')->count(),
        ];

        $upcomingEvents = Event::with('client')
            ->where('event_date', '>=', today())
            ->where('status', '!=', 'Cancelled')
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        $recentBeos = Beo::with('event')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $todayForecast = Event::whereDate('event_date', today())
            ->where('status', '!=', 'Cancelled')
            ->orderBy('venue')
            ->orderBy('start_time')
            ->get()
            ->groupBy('venue');

        $allPayments = Payment::all();
        $pendingPayments  = $allPayments->where('status', 'Pending')->sum(fn ($payment) => (float) $payment->amount);
        $receivedPayments = $allPayments->where('status', '!=', 'Pending')->sum(fn ($payment) => (float) $payment->amount);

        // For Operations users: their pending BEOs
        $myPendingBeos = null;
        if ($user->role === 'Operations' && $user->department) {
            $myPendingBeos = DepartmentReadiness::with('beo.event')
                ->where('department', $user->department)
                ->where('status', 'Pending')
                ->orderByDesc('created_at')
                ->take(5)
                ->get();
        }

        return view('dashboard.index', compact(
            'user', 'stats', 'upcomingEvents', 'recentBeos',
            'todayForecast', 'pendingPayments', 'receivedPayments', 'myPendingBeos'
        ));
    }
}
