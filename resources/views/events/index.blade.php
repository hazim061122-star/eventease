@extends('layouts.app')
@section('title', 'Events')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">Event Bookings</h1>
    @if(in_array(auth()->user()->role, ['Sales','Admin']))
        <a href="{{ route('events.create') }}" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-4 py-2 rounded-lg">+ Create Event</a>
    @endif
</div>

<form method="GET" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4 flex gap-3 flex-wrap">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search event name..."
           class="border border-slate-300 rounded-lg px-3 py-2 text-sm flex-1 min-w-[180px] focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    <input type="date" name="date_from" value="{{ request('date_from') }}" title="From date"
           class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    <input type="date" name="date_to" value="{{ request('date_to') }}" title="To date"
           class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
        <option value="">All Status</option>
        @foreach(['Tentative','Confirmed','Completed','Cancelled'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <button class="bg-slate-700 hover:bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Filter</button>
    @if(request('search') || request('status') || request('date_from') || request('date_to'))
        <a href="{{ route('events.index') }}" class="text-sm text-slate-500 hover:underline self-center">Clear</a>
    @endif
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2 px-4">Event Name</th>
                <th class="py-2 px-4">Client</th>
                <th class="py-2 px-4">Date</th>
                <th class="py-2 px-4">Venue</th>
                <th class="py-2 px-4">PAX</th>
                <th class="py-2 px-4">Status</th>
                <th class="py-2 px-4"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr class="border-b border-slate-100 hover:bg-slate-50">
                <td class="py-2 px-4 font-medium text-slate-800">{{ $event->event_name }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $event->client->client_name ?? '—' }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $event->event_date->format('d M Y') }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $event->venue }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $event->pax_number }}</td>
                <td class="py-2 px-4">
                    @if(in_array(auth()->user()->role, ['Sales','Admin']))
                        {{-- Quick status update inline --}}
                        <form method="POST" action="{{ route('events.status', $event) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="text-xs border rounded px-1.5 py-0.5 focus:outline-none
                                    {{ $event->status === 'Confirmed' ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : ($event->status === 'Tentative' ? 'bg-amber-50 border-amber-300 text-amber-700' : ($event->status === 'Cancelled' ? 'bg-red-50 border-red-300 text-red-700' : 'bg-slate-50 border-slate-300 text-slate-600')) }}">
                                @foreach(['Tentative','Confirmed','Completed','Cancelled'] as $s)
                                    <option value="{{ $s }}" @selected($event->status === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                        </form>
                    @else
                        <span class="px-2 py-0.5 rounded text-xs font-medium
                            {{ $event->status === 'Confirmed' ? 'bg-emerald-100 text-emerald-700' : ($event->status === 'Tentative' ? 'bg-amber-100 text-amber-700' : ($event->status === 'Cancelled' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-600')) }}">
                            {{ $event->status }}
                        </span>
                    @endif
                </td>
                <td class="py-2 px-4 whitespace-nowrap">
                    <a href="{{ route('events.show', $event) }}" class="text-[#14b8a6] hover:underline text-xs">View</a>
                    @if(in_array(auth()->user()->role, ['Sales','Admin']))
                        | <a href="{{ route('events.edit', $event) }}" class="text-slate-500 hover:underline text-xs">Edit</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="py-8 text-center text-slate-400">No events found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $events->links() }}</div>

@endsection
