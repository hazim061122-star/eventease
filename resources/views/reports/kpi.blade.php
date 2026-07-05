@extends('layouts.app')
@section('title', 'KPI Report')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">Monthly KPI Sales Report</h1>
    <a href="{{ route('reports.kpi', ['month' => $start->format('Y-m'), 'export' => 1]) }}"
       class="bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg">⬇ Export PDF</a>
</div>

<form method="GET" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4 flex gap-3">
    <input type="month" name="month" value="{{ $start->format('Y-m') }}"
           class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    <button class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm px-4 py-2 rounded-lg">View</button>
</form>

@if(in_array(auth()->user()->role, ['GM','Admin']))
<form method="POST" action="{{ route('reports.kpi.target') }}" class="bg-white border border-slate-200 rounded-xl p-4 mb-4 flex gap-3 items-end flex-wrap">
    @csrf @method('PATCH')
    <input type="hidden" name="month" value="{{ $start->format('Y-m') }}">
    <div><label class="block text-xs text-slate-500 mb-1">Revenue Target (RM)</label><input type="number" step="0.01" min="0" name="revenue_target" value="{{ $target->revenue_target }}" class="border rounded px-3 py-2 text-sm"></div>
    <div><label class="block text-xs text-slate-500 mb-1">Event Target</label><input type="number" min="1" name="event_target" value="{{ $target->event_target }}" class="border rounded px-3 py-2 text-sm"></div>
    <button class="bg-slate-700 text-white px-4 py-2 rounded text-sm">Save Target</button>
</form>
@endif

<p class="text-sm text-slate-500 mb-4">
    Period: <strong>{{ $start->format('d M Y') }}</strong> — <strong>{{ $end->format('d M Y') }}</strong>
</p>

{{-- KPI Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <p class="text-xs text-slate-500 mb-1">Total Events</p>
        <p class="text-3xl font-bold text-slate-800">{{ $totalEvents }}</p>
        <p class="text-xs text-slate-400 mt-1">All statuses this month</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <p class="text-xs text-slate-500 mb-1">Confirmed Events</p>
        <p class="text-3xl font-bold text-emerald-600">{{ $confirmedEvents }}</p>
        <p class="text-xs text-slate-400 mt-1">
            @if($totalEvents > 0)
                {{ round(($confirmedEvents / $totalEvents) * 100) }}% confirmation rate
            @else
                No events this period
            @endif
        </p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <p class="text-xs text-slate-500 mb-1">Total Revenue</p>
        <p class="text-3xl font-bold text-[#1e3a5f]">RM {{ number_format($totalRevenue, 2) }}</p>
        <p class="text-xs text-slate-400 mt-1">Received & Verified payments</p>
    </div>
</div>

{{-- Visual Progress Bars --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 mb-6">
    <h2 class="text-sm font-semibold text-slate-600 mb-4">📊 Visual Overview</h2>

    {{-- Confirmation Rate Bar --}}
    <div class="mb-4">
        <div class="flex justify-between text-xs text-slate-500 mb-1">
            <span>Confirmation Rate</span>
            <span class="font-semibold text-slate-700">
                {{ $totalEvents > 0 ? round(($confirmedEvents / $totalEvents) * 100) : 0 }}%
            </span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-3">
            <div class="bg-emerald-500 h-3 rounded-full transition-all"
                 style="width: {{ $totalEvents > 0 ? round(($confirmedEvents / $totalEvents) * 100) : 0 }}%"></div>
        </div>
        <p class="text-xs text-slate-400 mt-1">{{ $confirmedEvents }} confirmed out of {{ $totalEvents }} total</p>
    </div>

    {{-- Event Status Breakdown --}}
    @php
        $statuses = [
            'Confirmed'  => ['count' => $confirmedEvents,                         'color' => 'bg-emerald-500'],
            'Tentative'  => ['count' => $tentativeEvents ?? 0,                    'color' => 'bg-amber-400'],
            'Completed'  => ['count' => $completedEvents ?? 0,                    'color' => 'bg-blue-500'],
            'Cancelled'  => ['count' => $cancelledEvents ?? 0,                    'color' => 'bg-red-400'],
        ];
    @endphp
    <div class="mb-4">
        <p class="text-xs text-slate-500 mb-2">Event Status Breakdown</p>
        <div class="flex rounded-full overflow-hidden h-4">
            @foreach($statuses as $label => $data)
                @if($data['count'] > 0 && $totalEvents > 0)
                <div class="{{ $data['color'] }} h-4 transition-all"
                     style="width: {{ round(($data['count'] / $totalEvents) * 100) }}%"
                     title="{{ $label }}: {{ $data['count'] }}"></div>
                @endif
            @endforeach
            @if($totalEvents === 0)
                <div class="bg-slate-200 h-4 w-full rounded-full"></div>
            @endif
        </div>
        <div class="flex flex-wrap gap-3 mt-2">
            @foreach($statuses as $label => $data)
            <span class="flex items-center gap-1 text-xs text-slate-500">
                <span class="w-2.5 h-2.5 rounded-full {{ $data['color'] }} inline-block"></span>
                {{ $label }} ({{ $data['count'] }})
            </span>
            @endforeach
        </div>
    </div>

    {{-- Revenue target (simple visual) --}}
    @php $revenueTarget = (float) $target->revenue_target; @endphp
    <div>
        <div class="flex justify-between text-xs text-slate-500 mb-1">
            <span>Revenue vs Target (RM {{ number_format($revenueTarget, 0) }})</span>
            <span class="font-semibold text-slate-700">RM {{ number_format($totalRevenue, 2) }}</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-3">
            <div class="{{ $totalRevenue >= $revenueTarget ? 'bg-emerald-500' : 'bg-[#14b8a6]' }} h-3 rounded-full transition-all"
                 style="width: {{ $revenueTarget > 0 ? min(100, ($totalRevenue / $revenueTarget) * 100) : 100 }}%"></div>
        </div>
        <p class="text-xs text-slate-400 mt-1">
            @if($totalRevenue >= $revenueTarget)
                🎉 Target achieved!
            @else
                RM {{ number_format($revenueTarget - $totalRevenue, 2) }} remaining to target
            @endif
        </p>
    </div>
</div>

@endsection
