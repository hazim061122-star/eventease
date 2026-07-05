@extends('layouts.app')
@section('title', 'BEO')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">Banquet Event Orders</h1>
</div>

<form method="GET" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4 flex gap-3 flex-wrap">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search BEO number or event name..."
           class="border border-slate-300 rounded-lg px-3 py-2 text-sm flex-1 min-w-[200px] focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
        <option value="">All Status</option>
        <option value="distributed" @selected(request('status') === 'distributed')>Distributed</option>
        <option value="pending" @selected(request('status') === 'pending')>Pending Distribution</option>
    </select>
    <button class="bg-slate-700 hover:bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Filter</button>
    @if(request('search') || request('status'))
        <a href="{{ route('beo.index') }}" class="text-sm text-slate-500 hover:underline self-center">Clear</a>
    @endif
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2 px-4">BEO No.</th>
                <th class="py-2 px-4">Event</th>
                <th class="py-2 px-4">Date</th>
                <th class="py-2 px-4">Generated</th>
                <th class="py-2 px-4">Attachments</th>
                <th class="py-2 px-4">Status</th>
                <th class="py-2 px-4"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($beos as $beo)
            <tr class="border-b border-slate-100 hover:bg-slate-50">
                <td class="py-2 px-4 font-medium text-[#1e3a5f]">{{ $beo->beo_number }}</td>
                <td class="py-2 px-4 text-slate-700">{{ $beo->event->event_name ?? '—' }}</td>
                <td class="py-2 px-4 text-slate-500">{{ $beo->event->event_date?->format('d M Y') ?? '—' }}</td>
                <td class="py-2 px-4 text-slate-500">{{ $beo->generated_date?->format('d M Y, H:i') ?? '—' }}</td>
                <td class="py-2 px-4 text-slate-500">
                    @if($beo->attachments && count($beo->attachments))
                        <span class="bg-slate-100 text-slate-600 text-xs px-2 py-0.5 rounded">
                            📎 {{ count($beo->attachments) }}
                        </span>
                    @else
                        <span class="text-slate-300">—</span>
                    @endif
                </td>
                <td class="py-2 px-4">
                    @if($beo->distributed_date)
                        <span class="bg-emerald-100 text-emerald-700 text-xs px-2 py-0.5 rounded font-medium">Distributed</span>
                    @else
                        <span class="bg-amber-100 text-amber-700 text-xs px-2 py-0.5 rounded font-medium">Pending</span>
                    @endif
                </td>
                <td class="py-2 px-4">
                    <a href="{{ route('beo.show', $beo) }}" class="text-[#14b8a6] hover:underline text-xs">View</a>
                    @if(!$beo->distributed_date && in_array(auth()->user()->role, ['Sales','Admin']))
                        | <a href="{{ route('beo.distribute', $beo) }}" class="text-slate-500 hover:underline text-xs">Distribute</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="py-8 text-center text-slate-400">No BEOs found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $beos->links() }}</div>

@endsection
