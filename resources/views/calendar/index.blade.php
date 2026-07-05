@extends('layouts.app')
@section('title', 'Banquet Calendar')
@section('content')

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-lg font-semibold text-slate-800">Banquet Calendar</h1>
            <p class="text-xs text-slate-400 mt-0.5">{{ $startDate->format('d M') }} – {{ $startDate->copy()->addDays(6)->format('d M Y') }}</p>
        </div>
        <div class="flex gap-2 items-center">
            <a href="{{ route('calendar.index') }}"
               class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs px-3 py-1.5 rounded-lg">Today</a>
            <a href="{{ route('calendar.index', ['start' => $startDate->copy()->subDays(7)->toDateString()]) }}"
               class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm px-3 py-1.5 rounded-lg">‹ Prev</a>
            <a href="{{ route('calendar.index', ['start' => $startDate->copy()->addDays(7)->toDateString()]) }}"
               class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm px-3 py-1.5 rounded-lg">Next ›</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr>
                    <th class="bg-[#1e3a5f] text-white py-2 px-3 text-left rounded-tl-lg w-32">Room</th>
                    @foreach($days as $day)
                    @php $isToday = $day->isToday(); @endphp
                    <th class="py-2 px-3 text-left text-xs font-semibold
                        {{ $isToday ? 'bg-[#14b8a6] text-white' : 'bg-[#1e3a5f] text-white' }}">
                        <div>{{ $day->format('D') }}</div>
                        <div class="{{ $isToday ? 'text-white' : 'text-slate-300' }} font-bold text-sm">{{ $day->format('d') }}</div>
                        <div class="{{ $isToday ? 'text-white/80' : 'text-slate-400' }} text-[10px] font-normal">{{ $day->format('M') }}</div>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($venues as $venue)
                <tr class="border-b border-slate-100">
                    <td class="py-2 px-3 font-medium text-slate-700 bg-slate-50 text-xs">{{ $venue }}</td>
                    @foreach($days as $day)
                    @php
                        $key = $venue . '|' . $day->format('Y-m-d');
                        $dayEvents = $events->get($key);
                        $isToday = $day->isToday();
                    @endphp
                    <td class="py-2 px-2 align-top {{ $isToday ? 'bg-teal-50/50' : '' }}" style="min-width: 110px;">
                        @if($dayEvents && $dayEvents->count())
                            @foreach($dayEvents as $e)
                            @php
                                $color = match($e->status) {
                                    'Confirmed' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'Tentative' => 'bg-amber-100 text-amber-700 border-amber-200',
                                    default     => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                                $st = substr($e->start_time, 0, 5);
                            @endphp
                            <a href="{{ route('events.show', $e) }}"
                               class="block {{ $color }} border text-[11px] px-1.5 py-1 rounded mb-1 leading-tight hover:opacity-80 transition">
                                <div class="font-semibold truncate">{{ $e->event_name }}</div>
                                <div class="opacity-70">{{ $st }} · {{ $e->pax_number }}pax</div>
                            </a>
                            @endforeach
                        @else
                            <span class="text-slate-200 text-xs">—</span>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Legend + summary --}}
    <div class="flex items-center justify-between mt-4">
        <div class="flex gap-4 text-xs text-slate-500">
            <span class="flex items-center gap-1.5">
                <span class="w-3 h-3 bg-emerald-100 border border-emerald-200 rounded inline-block"></span> Confirmed
            </span>
            <span class="flex items-center gap-1.5">
                <span class="w-3 h-3 bg-amber-100 border border-amber-200 rounded inline-block"></span> Tentative
            </span>
            <span class="flex items-center gap-1.5">
                <span class="w-3 h-3 bg-teal-50 border border-teal-200 rounded inline-block"></span> Today
            </span>
        </div>
        @if(in_array(auth()->user()->role, ['Sales','Admin']))
        <a href="{{ route('events.create') }}"
           class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
            + New Event
        </a>
        @endif
    </div>
</div>

@endsection
