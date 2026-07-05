@extends('layouts.app')
@section('title', 'My Assigned BEOs')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">My Assigned BEOs</h1>
</div>

<div class="flex gap-2 mb-4">
    <a href="{{ route('readiness.my-beos') }}"
       class="px-3 py-1.5 rounded text-sm font-medium {{ !request('filter') ? 'bg-[#14b8a6] text-white' : 'bg-slate-100 text-slate-600' }}">
        All ({{ $counts['all'] }})
    </a>
    <a href="{{ route('readiness.my-beos', ['filter' => 'pending']) }}"
       class="px-3 py-1.5 rounded text-sm font-medium {{ request('filter') === 'pending' ? 'bg-[#14b8a6] text-white' : 'bg-slate-100 text-slate-600' }}">
        Pending ({{ $counts['pending'] }})
    </a>
    <a href="{{ route('readiness.my-beos', ['filter' => 'acknowledged']) }}"
       class="px-3 py-1.5 rounded text-sm font-medium {{ request('filter') === 'acknowledged' ? 'bg-[#14b8a6] text-white' : 'bg-slate-100 text-slate-600' }}">
        Acknowledged ({{ $counts['acknowledged'] }})
    </a>
</div>

<div class="space-y-3">
    @forelse($items as $item)
    @php
        $st = substr($item->beo->event->start_time, 0, 5);
        $et = substr($item->beo->event->end_time,   0, 5);
    @endphp
    <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-4 flex items-center justify-between">
        <div>
            <p class="font-medium text-slate-800">{{ $item->beo->beo_number }}</p>
            <p class="text-sm text-slate-700">{{ $item->beo->event->event_name }}</p>
            <p class="text-xs text-slate-500">
                {{ $item->beo->event->event_date->format('d F Y') }} &middot;
                {{ $st }}-{{ $et }} &middot;
                {{ $item->beo->event->venue }} &middot; {{ $item->beo->event->pax_number }} pax
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 rounded text-xs font-medium
                {{ $item->status === 'Pending' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                {{ $item->status }}
            </span>
            <a href="{{ route('beo.show', $item->beo) }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-3 py-1.5 rounded">View</a>
            @if($item->status === 'Pending')
                <form method="POST" action="{{ route('readiness.acknowledge', $item) }}">
                    @csrf
                    <button type="submit" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-3 py-1.5 rounded">Acknowledge</button>
                </form>
            @else
                <form method="POST" action="{{ route('readiness.status', $item) }}" class="flex items-center gap-1 flex-wrap justify-end">
                    @csrf @method('PATCH')
                    <select name="status" class="text-xs border border-slate-300 rounded px-1 py-1">
                        @foreach(['Confirmed','Need Changes','Ready'] as $s)
                            <option value="{{ $s }}" @selected($item->status === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="notes" value="{{ $item->notes }}" maxlength="255" placeholder="Remarks (optional)"
                           class="text-xs border border-slate-300 rounded px-2 py-1 w-36">
                    <button type="submit" class="bg-slate-600 hover:bg-slate-700 text-white text-xs px-2 py-1 rounded">Update</button>
                </form>
            @endif
        </div>
    </div>
    @empty
    <p class="text-slate-400 text-sm">No BEOs assigned to your department yet.</p>
    @endforelse
</div>

@endsection
