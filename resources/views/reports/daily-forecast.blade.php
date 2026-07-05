@extends('layouts.app')
@section('title', 'Daily Forecast')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">Daily Banquet Forecast</h1>
    <a href="{{ route('reports.daily-forecast', ['date' => $date->toDateString(), 'export' => 1]) }}"
       class="bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded">⬇ Export PDF</a>
</div>

<form method="GET" class="bg-white rounded-lg shadow-sm border border-slate-200 p-4 mb-4 flex gap-3">
    <input type="date" name="date" value="{{ $date->toDateString() }}" class="border border-slate-300 rounded px-3 py-2 text-sm">
    <button class="bg-slate-700 text-white text-sm px-4 py-2 rounded">View</button>
</form>

<div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2 px-4">Time</th>
                <th class="py-2 px-4">Event</th>
                <th class="py-2 px-4">Client</th>
                <th class="py-2 px-4">Venue</th>
                <th class="py-2 px-4">PAX</th>
                <th class="py-2 px-4">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            @php
                $st = substr($event->start_time, 0, 5);
                $et = substr($event->end_time,   0, 5);
            @endphp
            <tr class="border-b border-slate-100">
                <td class="py-2 px-4">{{ $st }} - {{ $et }}</td>
                <td class="py-2 px-4">{{ $event->event_name }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $event->client->client_name ?? '-' }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $event->venue }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $event->pax_number }}</td>
                <td class="py-2 px-4">
                    <span class="px-2 py-0.5 rounded text-xs font-medium
                        {{ $event->status === 'Confirmed' ? 'bg-emerald-100 text-emerald-700' : ($event->status === 'Tentative' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                        {{ $event->status }}
                    </span>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="py-6 text-center text-slate-400">No events scheduled for this date.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
