<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Event;
use App\Models\Notification;
use App\Models\User;
use App\Services\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('client');

        if (auth()->user()->isCustomer()) {
            $query->whereHas('client', fn ($clientQuery) => $clientQuery->where('user_id', auth()->id()));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('event_name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('event_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('event_date', '<=', $request->date_to);
        }

        $events = $query->orderBy('event_date', 'desc')->paginate(15);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_name'       => 'required|string|max:100',
            'event_type'       => 'required|string|max:50',
            'event_date'       => 'required|date',
            'start_time'       => 'required',
            'end_time'         => 'required|after:start_time',
            'venue'            => 'required|string|max:100',
            'pax_number'       => 'required|integer|min:1',
            'setup_type'       => 'nullable|string|max:50',
            'special_requests' => 'nullable|string|max:500',
            'total_price'      => 'nullable|numeric|min:0',
            'client_name'      => 'required|string|max:100',
            'contact_person'   => 'nullable|string|max:100',
            'phone'            => 'nullable|string|max:20',
            'email'            => 'nullable|email|max:100',
        ]);

        if (Event::hasConflict($validated['venue'], $validated['event_date'], $validated['start_time'], $validated['end_time'])) {
            return back()->withInput()->withErrors([
                'venue' => 'This venue is already booked for an overlapping time slot. Please choose a different room or time.',
            ]);
        }

        $event = DB::transaction(function () use ($validated) {
            $client = !empty($validated['email'])
                ? Client::where('email_hash', Client::lookupHash($validated['email']))->orderByRaw('user_id IS NULL')->first()
                : null;

            $client ??= Client::create([
                'client_name'    => $validated['client_name'],
                'contact_person' => $validated['contact_person'] ?? null,
                'phone_number'   => $validated['phone'] ?? null,
                'email'          => $validated['email'] ?? null,
                'created_by'     => auth()->id(),
            ]);

            $event = Event::create([
                'client_id'        => $client->id,
                'event_name'       => $validated['event_name'],
                'event_type'       => $validated['event_type'],
                'event_date'       => $validated['event_date'],
                'start_time'       => $validated['start_time'],
                'end_time'         => $validated['end_time'],
                'venue'            => $validated['venue'],
                'pax_number'       => $validated['pax_number'],
                'setup_type'       => $validated['setup_type'] ?? null,
                'special_requests' => $validated['special_requests'] ?? null,
                'total_price'      => $validated['total_price'] ?? null,
                'status'           => 'Tentative',
                'created_by'       => auth()->id(),
            ]);

            AuditLog::record('CREATE', 'events', $event->id, null, $event->toArray());

            User::where('role', 'GM')->where('is_active', true)->each(function ($gm) use ($event) {
                SystemNotifier::send($gm, 'New Event', "New event '{$event->event_name}' created for {$event->event_date->format('d M Y')} at {$event->venue}.");
            });

            return $event;
        });

        return redirect()->route('events.show', $event)->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        if (auth()->user()->isCustomer() && $event->client?->user_id !== auth()->id()) {
            abort(403, 'You can only view your own events.');
        }

        $event->load('client', 'beos', 'payments');
        AuditLog::record('READ', 'events', $event->id);

        if (auth()->user()->isCustomer()) {
            return view('customer.event', compact('event'));
        }
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'event_name'       => 'required|string|max:100',
            'event_type'       => 'required|string|max:50',
            'event_date'       => 'required|date',
            'start_time'       => 'required',
            'end_time'         => 'required|after:start_time',
            'venue'            => 'required|string|max:100',
            'pax_number'       => 'required|integer|min:1',
            'setup_type'       => 'nullable|string|max:50',
            'special_requests' => 'nullable|string|max:500',
            'total_price'      => 'nullable|numeric|min:0',
            'status'           => 'required|in:Tentative,Confirmed,Completed,Cancelled',
        ]);

        if (Event::hasConflict($validated['venue'], $validated['event_date'], $validated['start_time'], $validated['end_time'], $event->id)) {
            return back()->withInput()->withErrors([
                'venue' => 'This venue is already booked for an overlapping time slot.',
            ]);
        }

        $old = $event->toArray();
        $event->update($validated);
        AuditLog::record('UPDATE', 'events', $event->id, $old, $event->toArray());

        return redirect()->route('events.show', $event)->with('success', 'Event updated successfully.');
    }

    public function updateStatus(Request $request, Event $event)
    {
        $request->validate(['status' => 'required|in:Tentative,Confirmed,Completed,Cancelled']);
        $old = $event->only(['status']);
        $event->update(['status' => $request->status]);
        AuditLog::record('UPDATE', 'events', $event->id, $old, ['status' => $request->status]);

        if ($request->status === 'Cancelled') {
            $recipients = User::where('role', 'Operations')
                ->whereIn('department', $event->beos()->with('readiness')->get()->flatMap->readiness->pluck('department')->unique())
                ->get();
            if ($event->client?->user) $recipients->push($event->client->user);
            $recipients->unique('id')->each(fn ($user) => SystemNotifier::send($user, 'Cancellation', "Event '{$event->event_name}' on {$event->event_date->format('d M Y')} has been cancelled."));
        }
        return back()->with('success', "'{$event->event_name}' status updated to {$request->status}.");
    }

    public function destroy(Event $event)
    {
        $old = $event->toArray();
        $event->delete();
        AuditLog::record('DELETE', 'events', $event->id, $old, null);
        return redirect()->route('events.index')->with('success', 'Event deleted.');
    }
}
