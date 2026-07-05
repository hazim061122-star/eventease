@extends('layouts.app')
@section('title', 'Customer Dashboard')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-semibold text-slate-800">Welcome, {{ $user->full_name }}</h1>
    <p class="text-sm text-slate-500 mt-1">Here are the events linked to your customer account.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs font-medium text-slate-500">Total Events</p>
        <p class="text-3xl font-bold text-[#1e3a5f] mt-1">{{ $events->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs font-medium text-slate-500">Upcoming</p>
        <p class="text-3xl font-bold text-[#14b8a6] mt-1">{{ $events->where('event_date', '>=', today())->where('status', '!=', 'Cancelled')->count() }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-200 flex justify-between items-center">
        <h2 class="font-semibold text-slate-700">My Events</h2>
        <a href="{{ route('events.index') }}" class="text-sm text-[#14b8a6] hover:underline">View all</a>
    </div>
    @forelse($events->take(5) as $event)
        <a href="{{ route('events.show', $event) }}" class="flex items-center justify-between px-5 py-4 border-b border-slate-100 hover:bg-slate-50">
            <div><p class="font-medium text-slate-800">{{ $event->event_name }}</p><p class="text-xs text-slate-500">{{ $event->event_date->format('d M Y') }} · {{ $event->venue }}</p></div>
            <span class="text-xs font-medium px-2 py-1 rounded bg-slate-100 text-slate-600">{{ $event->status }}</span>
        </a>
    @empty
        <p class="p-6 text-sm text-slate-500">No event is linked yet. Ensure this account uses the same email supplied to our Sales team.</p>
    @endforelse
</div>

@endsection
