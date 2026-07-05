@extends('layouts.app')
@section('title', auth()->user()->isCustomer() ? 'My Change Requests' : 'Customer Change Requests')
@section('content')
<h1 class="text-xl font-semibold text-slate-800 mb-4">{{ auth()->user()->isCustomer() ? 'My Change Requests' : 'Customer Change Requests' }}</h1>
<div class="space-y-3">
@forelse($requests as $item)
<div class="bg-white border border-slate-200 rounded-xl p-5">
    <div class="flex justify-between gap-4">
        <div><p class="font-semibold text-slate-800">{{ $item->subject }}</p><p class="text-sm text-slate-500">{{ $item->event->event_name }} · {{ $item->requester->full_name }}</p></div>
        <span class="text-xs font-medium bg-slate-100 rounded px-2 py-1 h-fit">{{ $item->status }}</span>
    </div>
    <p class="text-sm text-slate-700 mt-3 whitespace-pre-line">{{ $item->details }}</p>
    @if($item->staff_response)<div class="mt-3 bg-emerald-50 p-3 rounded text-sm text-emerald-800"><strong>Response:</strong> {{ $item->staff_response }}</div>@endif
    @if(!auth()->user()->isCustomer() && $item->status === 'Pending')
    <form method="POST" action="{{ route('change-requests.update', $item) }}" class="mt-4 grid md:grid-cols-[160px_1fr_auto] gap-2">
        @csrf @method('PATCH')
        <select name="status" required class="border rounded px-3 py-2 text-sm"><option>Approved</option><option>Rejected</option><option>Completed</option></select>
        <input name="staff_response" required maxlength="2000" placeholder="Response to customer" class="border rounded px-3 py-2 text-sm">
        <button class="bg-[#14b8a6] text-white px-4 py-2 rounded text-sm">Send Update</button>
    </form>
    @endif
</div>
@empty
<div class="bg-white border rounded-xl p-8 text-center text-slate-500">No change requests found.</div>
@endforelse
</div>
<div class="mt-4">{{ $requests->links() }}</div>
@endsection
