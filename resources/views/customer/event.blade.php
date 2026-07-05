@extends('layouts.app')
@section('title', $event->event_name)
@section('content')

<div class="flex items-center justify-between mb-5">
    <div><h1 class="text-2xl font-semibold text-slate-800">{{ $event->event_name }}</h1><p class="text-sm text-slate-500">{{ $event->event_type }}</p></div>
    <a href="{{ route('events.index') }}" class="bg-slate-200 text-slate-700 text-sm px-4 py-2 rounded-lg">Back to My Events</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="font-semibold text-slate-700 mb-4">Event Details</h2>
        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-slate-500">Status</dt><dd class="font-medium">{{ $event->status }}</dd>
            <dt class="text-slate-500">Date</dt><dd>{{ $event->event_date->format('d F Y') }}</dd>
            <dt class="text-slate-500">Time</dt><dd>{{ substr($event->start_time, 0, 5) }} – {{ substr($event->end_time, 0, 5) }}</dd>
            <dt class="text-slate-500">Venue</dt><dd>{{ $event->venue }}</dd>
            <dt class="text-slate-500">Guests</dt><dd>{{ $event->pax_number }} pax</dd>
            <dt class="text-slate-500">Setup</dt><dd>{{ $event->setup_type ?? 'Not specified' }}</dd>
        </dl>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="font-semibold text-slate-700 mb-4">Package & Payment</h2>
        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-slate-500">Package Price</dt><dd>RM {{ number_format((float) $event->total_price, 2) }}</dd>
            <dt class="text-slate-500">Paid</dt><dd class="text-emerald-600">RM {{ number_format($event->totalPaid(), 2) }}</dd>
            <dt class="text-slate-500">Outstanding</dt><dd class="font-medium">RM {{ number_format($event->outstandingBalance(), 2) }}</dd>
        </dl>
        @if($event->special_requests)<div class="mt-5 bg-amber-50 rounded-lg p-3"><p class="text-xs font-semibold text-amber-700">Special Requests</p><p class="text-sm text-amber-800 mt-1">{{ $event->special_requests }}</p></div>@endif
    </div>
</div>

<div class="mt-5 bg-white rounded-xl border border-slate-200 p-5">
    <h2 class="font-semibold text-slate-700 mb-1">Request an Event Change</h2>
    <p class="text-xs text-slate-500 mb-4">Requests are reviewed by the event team and do not directly alter a confirmed booking.</p>
    <form method="POST" action="{{ route('change-requests.store', $event) }}" class="space-y-3">
        @csrf
        <input name="subject" required maxlength="100" placeholder="What would you like to change?" class="w-full border rounded-lg px-3 py-2 text-sm">
        <textarea name="details" required maxlength="2000" rows="4" placeholder="Describe the requested change" class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        <button class="bg-[#14b8a6] text-white px-4 py-2 rounded-lg text-sm font-medium">Submit Change Request</button>
    </form>
</div>

@endsection
