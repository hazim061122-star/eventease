@extends('layouts.app')
@section('title', 'Readiness Dashboard')
@section('content')

<h1 class="text-xl font-semibold text-slate-800 mb-4">Event Readiness Status</h1>

<div class="bg-white rounded-lg shadow-sm border border-slate-200 p-4 mb-4">
    <form method="GET" class="flex gap-2 items-end">
        <div class="flex-1">
            <label class="block text-xs font-medium text-slate-500 mb-1">Select BEO / Event</label>
            <select name="beo" onchange="this.form.submit()" class="w-full border border-slate-300 rounded px-3 py-2 text-sm">
                <option value="">-- Select a BEO --</option>
                @foreach($beos as $b)
                    <option value="{{ $b->id }}" @selected($selectedBeo && $selectedBeo->id === $b->id)>
                        {{ $b->beo_number }} &mdash; {{ $b->event->event_name ?? '-' }} ({{ $b->event->event_date?->format('d M Y') ?? '-' }})
                    </option>
                @endforeach
            </select>
        </div>
    </form>
</div>

@if($selectedBeo)
<div class="bg-white rounded-lg shadow-sm border border-slate-200 p-4 mb-4">
    <div class="flex flex-wrap gap-6 text-sm">
        <div><span class="text-slate-500">Event:</span> <span class="font-medium">{{ $selectedBeo->event->event_name }}</span></div>
        <div><span class="text-slate-500">Date:</span> {{ $selectedBeo->event->event_date->format('d F Y') }}</div>
        <div><span class="text-slate-500">Venue:</span> {{ $selectedBeo->event->venue }}</div>
        <div><span class="text-slate-500">PAX:</span> {{ $selectedBeo->event->pax_number }}</div>
        <div>
            <span class="text-slate-500">Overall Readiness:</span>
            <span class="bg-amber-100 text-amber-700 text-xs px-2 py-0.5 rounded font-medium">
                In Progress ({{ $overall['ready'] }}/{{ $overall['total'] }})
            </span>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2 px-4">Department</th>
                <th class="py-2 px-4">Status</th>
                <th class="py-2 px-4">Date Acknowledged</th>
                <th class="py-2 px-4">Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($readinessList as $r)
            <tr class="border-b border-slate-100">
                <td class="py-2 px-4 font-medium">{{ $r->department }}</td>
                <td class="py-2 px-4">
                    <span class="px-2 py-0.5 rounded text-xs font-medium
                        {{ in_array($r->status, ['Ready','Confirmed']) ? 'bg-emerald-100 text-emerald-700' : ($r->status === 'Need Changes' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                        {{ $r->status }}
                    </span>
                </td>
                <td class="py-2 px-4 text-slate-600">{{ $r->acknowledged_date?->format('d M Y, H:i') ?? '-' }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $r->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="py-4 text-center text-slate-400">No departments assigned yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@else
<p class="text-slate-400 text-sm">No BEOs available yet.</p>
@endif

@endsection
