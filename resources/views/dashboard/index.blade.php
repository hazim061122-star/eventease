@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-800">Welcome back, {{ $user->full_name }} 👋</h1>
        <p class="text-sm text-slate-400 mt-0.5">{{ $user->role }}{{ $user->department ? ' · ' . $user->department : '' }} · {{ now()->format('l, d F Y') }}</p>
    </div>
    @if(in_array($user->role, ['Sales','Admin']))
        <a href="{{ route('events.create') }}" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-4 py-2 rounded-lg">+ New Event</a>
    @endif
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
        <p class="text-xs text-slate-500 mb-1">Total Events</p>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['events'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
        <p class="text-xs text-slate-500 mb-1">Total BEOs</p>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['beos'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
        <p class="text-xs text-slate-500 mb-1">Events Today</p>
        <p class="text-2xl font-bold text-[#14b8a6]">{{ $stats['today_events'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
        <p class="text-xs text-slate-500 mb-1">Total Clients</p>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['clients'] }}</p>
    </div>
</div>

{{-- Payment Summary (visible to GM, Accounts, Admin) --}}
@if(in_array($user->role, ['GM','Accounts','Admin']))
<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-4">
        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 text-lg">⏳</div>
        <div>
            <p class="text-xs text-slate-500">Pending Payments</p>
            <p class="text-xl font-bold text-amber-600">RM {{ number_format($pendingPayments, 2) }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-4">
        <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-lg">✅</div>
        <div>
            <p class="text-xs text-slate-500">Received Payments</p>
            <p class="text-xl font-bold text-emerald-600">RM {{ number_format($receivedPayments, 2) }}</p>
        </div>
    </div>
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    {{-- Upcoming Events --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-700">Upcoming Events</h2>
            @if(in_array($user->role, ['GM','Sales','Admin']))
                <a href="{{ route('events.index') }}" class="text-xs text-[#14b8a6] hover:underline">View all →</a>
            @endif
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-slate-400 border-b border-slate-100">
                    <th class="pb-2">Event</th>
                    <th class="pb-2">Date</th>
                    <th class="pb-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingEvents as $event)
                <tr class="border-b border-slate-100 last:border-0">
                    <td class="py-2 pr-2">
                        @if(in_array($user->role, ['GM','Sales','Admin']))
                            <a href="{{ route('events.show', $event) }}" class="text-[#14b8a6] hover:underline font-medium">{{ $event->event_name }}</a>
                        @else
                            <span class="font-medium text-slate-700">{{ $event->event_name }}</span>
                        @endif
                    </td>
                    <td class="py-2 text-slate-500 whitespace-nowrap">{{ $event->event_date->format('d M Y') }}</td>
                    <td class="py-2">
                        <span class="px-2 py-0.5 rounded text-xs font-medium
                            {{ $event->status === 'Confirmed' ? 'bg-emerald-100 text-emerald-700' : ($event->status === 'Tentative' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                            {{ $event->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="py-4 text-center text-slate-400 text-sm">No upcoming events.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Recent BEOs --}}
    @if(in_array($user->role, ['GM','Sales','Admin']))
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-700">Recent BEOs</h2>
            <a href="{{ route('beo.index') }}" class="text-xs text-[#14b8a6] hover:underline">View all →</a>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-slate-400 border-b border-slate-100">
                    <th class="pb-2">BEO No.</th>
                    <th class="pb-2">Event</th>
                    <th class="pb-2">Distributed</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBeos as $beo)
                <tr class="border-b border-slate-100 last:border-0">
                    <td class="py-2 pr-2">
                        <a href="{{ route('beo.show', $beo) }}" class="text-[#14b8a6] hover:underline font-medium">{{ $beo->beo_number }}</a>
                    </td>
                    <td class="py-2 text-slate-600 truncate max-w-[140px]">{{ $beo->event->event_name ?? '—' }}</td>
                    <td class="py-2">
                        @if($beo->distributed_date)
                            <span class="text-xs text-emerald-600">✓ {{ $beo->distributed_date->format('d M') }}</span>
                        @else
                            <span class="text-xs text-amber-500">Pending</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="py-4 text-center text-slate-400 text-sm">No BEOs yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    {{-- My BEOs for Operations staff --}}
    @if($user->role === 'Operations')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-700">My Pending BEOs</h2>
            <a href="{{ route('readiness.my-beos') }}" class="text-xs text-[#14b8a6] hover:underline">View all →</a>
        </div>
        @forelse($myPendingBeos ?? [] as $item)
        <div class="border-b border-slate-100 py-2 last:border-0">
            <p class="text-sm font-medium text-slate-700">{{ $item->beo->beo_number }}</p>
            <p class="text-xs text-slate-500">{{ $item->beo->event->event_name ?? '—' }} · {{ $item->beo->event->event_date?->format('d M Y') }}</p>
        </div>
        @empty
        <p class="text-sm text-slate-400 py-2">No pending BEOs.</p>
        @endforelse
    </div>
    @endif

</div>

{{-- Today's Banquet Forecast --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold text-slate-700">Today's Banquet Forecast</h2>
        @if(in_array($user->role, ['GM','Accounts','Admin']))
            <a href="{{ route('reports.daily-forecast') }}" class="text-xs text-[#14b8a6] hover:underline">Full report →</a>
        @endif
    </div>
    @if($todayForecast->isEmpty())
        <p class="text-sm text-slate-400">No events scheduled for today.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-slate-400 border-b border-slate-100">
                        <th class="pb-2">Room</th>
                        <th class="pb-2">Events</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($todayForecast as $venue => $venueEvents)
                    <tr class="border-b border-slate-100 last:border-0">
                        <td class="py-2 pr-4 font-medium text-slate-700 whitespace-nowrap">{{ $venue }}</td>
                        <td class="py-2">
                            @foreach($venueEvents as $e)
                            @php
                                $st = substr($e->start_time, 0, 5);
                                $et = substr($e->end_time,   0, 5);
                            @endphp
                            <span class="inline-block bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-2 py-1 rounded mr-1 mb-1">
                                {{ $st }}–{{ $et }} · {{ $e->event_name }}
                            </span>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
