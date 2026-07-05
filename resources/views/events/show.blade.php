@extends('layouts.app')
@section('title', $event->event_name)
@section('content')

@php
    $startTime = substr($event->start_time, 0, 5);
    $endTime   = substr($event->end_time,   0, 5);
    $totalPrice = (float) ($event->total_price ?? 0);
    $totalPaid = $event->totalPaid();
    $totalPending = $event->payments->where('status', 'Pending')->sum('amount');
    $outstanding = $event->outstandingBalance();
    $paymentPercent = $event->paymentPercent();
@endphp

<div class="flex items-center justify-between mb-4">
    <div>
        <h1 class="text-xl font-semibold text-slate-800">{{ $event->event_name }}</h1>
        <p class="text-xs text-slate-400 mt-0.5">{{ $event->event_type }} · {{ $event->event_date->format('d F Y') }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('events.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium px-3 py-2 rounded-lg">← Back</a>
        @if(in_array(auth()->user()->role, ['Sales','Admin']))
            <a href="{{ route('events.edit', $event) }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg">Edit</a>
            <a href="{{ route('beo.create', $event) }}" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-4 py-2 rounded-lg">Generate BEO</a>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Left: Event Details --}}
    <div class="md:col-span-2 space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-3 flex items-center gap-2">
                📅 Event Details
                <span class="ml-auto px-2 py-0.5 rounded text-xs font-medium
                    {{ $event->status === 'Confirmed' ? 'bg-emerald-100 text-emerald-700' :
                       ($event->status === 'Tentative' ? 'bg-amber-100 text-amber-700' :
                       ($event->status === 'Cancelled' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-600')) }}">
                    {{ $event->status }}
                </span>
            </h2>
            <div class="grid grid-cols-2 gap-x-6 gap-y-0">
                <table class="w-full text-sm">
                    <tr class="border-b border-slate-100"><td class="py-2 text-slate-500 w-2/5">Type</td><td class="py-2 font-medium">{{ $event->event_type }}</td></tr>
                    <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Date</td><td class="py-2">{{ $event->event_date->format('d M Y (l)') }}</td></tr>
                    <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Time</td><td class="py-2">{{ $startTime }} – {{ $endTime }}</td></tr>
                    <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Venue</td><td class="py-2">{{ $event->venue }}</td></tr>
                    <tr><td class="py-2 text-slate-500">PAX</td><td class="py-2">{{ $event->pax_number }} pax</td></tr>
                </table>
                <table class="w-full text-sm">
                    <tr class="border-b border-slate-100"><td class="py-2 text-slate-500 w-2/5">Setup</td><td class="py-2">{{ $event->setup_type ?? '—' }}</td></tr>
                    <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Client</td><td class="py-2 font-medium">{{ $event->client->client_name ?? '—' }}</td></tr>
                    <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Contact</td><td class="py-2">{{ $event->client->contact_person ?? '—' }}</td></tr>
                    <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Phone</td><td class="py-2">{{ $event->client->phone_number ?? '—' }}</td></tr>
                    <tr><td class="py-2 text-slate-500">Email</td><td class="py-2 text-xs">{{ $event->client->email ?? '—' }}</td></tr>
                </table>
            </div>
            @if($event->special_requests)
            <div class="mt-3 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2">
                <p class="text-xs font-semibold text-amber-700 mb-0.5">Special Requests</p>
                <p class="text-sm text-amber-800">{{ $event->special_requests }}</p>
            </div>
            @endif
        </div>

        {{-- Payment Summary --}}
        @if(in_array(auth()->user()->role, ['Accounts','Sales','GM','Admin']))
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-slate-600">💳 Payment Summary</h2>
                @if(in_array(auth()->user()->role, ['Accounts','Sales','Admin']))
                    <a href="{{ route('payments.create', $event) }}" class="text-xs text-[#14b8a6] hover:underline font-medium">+ Add Payment</a>
                @endif
            </div>
            @if($totalPrice > 0)
                <div class="bg-slate-50 rounded-lg p-3 mb-3">
                    <div class="grid grid-cols-2 gap-3 text-xs text-slate-500 mb-2">
                        <span>Total: <strong class="text-slate-800">RM {{ number_format($totalPrice, 2) }}</strong></span>
                        <span>Paid: <strong class="text-emerald-600">RM {{ number_format($totalPaid, 2) }}</strong></span>
                        @if($totalPending > 0)
                            <span>Pending: <strong class="text-amber-600">RM {{ number_format($totalPending, 2) }}</strong></span>
                        @endif
                        <span>Outstanding: <strong class="{{ $outstanding > 0 ? 'text-red-500' : 'text-emerald-600' }}">RM {{ number_format($outstanding, 2) }}</strong></span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2">
                        <div class="{{ $paymentPercent >= 100 ? 'bg-emerald-500' : 'bg-[#14b8a6]' }} h-2 rounded-full transition-all"
                             style="width: {{ $paymentPercent }}%"></div>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">{{ $paymentPercent }}% paid</p>
                </div>
            @else
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-3 text-xs text-amber-700">
                    No total package price set for this event, so the remaining balance cannot be calculated yet.
                </div>
            @endif

            @if($event->payments->isEmpty())
                <p class="text-sm text-slate-400 py-2">No payments recorded yet.</p>
            @else
                <div class="space-y-2 mb-3">
                    @foreach($event->payments as $payment)
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <div>
                            <span class="font-medium text-slate-700">{{ $payment->payment_type }}</span>
                            @if($payment->reference_number)
                                <span class="text-xs text-slate-400 ml-2">Ref: {{ $payment->reference_number }}</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-semibold text-slate-800">RM {{ number_format($payment->amount, 2) }}</span>
                            <span class="px-1.5 py-0.5 rounded text-xs font-medium
                                {{ $payment->status === 'Verified' ? 'bg-emerald-100 text-emerald-700' :
                                   ($payment->status === 'Received' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $payment->status }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
        @endif
    </div>

    {{-- Right sidebar --}}
    <div class="space-y-4">
        {{-- BEOs --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-slate-600">📄 BEOs</h2>
                @if(in_array(auth()->user()->role, ['Sales','Admin']))
                    <a href="{{ route('beo.create', $event) }}" class="text-xs text-[#14b8a6] hover:underline">+ Generate</a>
                @endif
            </div>
            @forelse($event->beos as $beo)
            <div class="flex items-center justify-between py-1.5 border-b border-slate-100 last:border-0">
                <a href="{{ route('beo.show', $beo) }}" class="text-sm text-[#14b8a6] hover:underline font-medium">{{ $beo->beo_number }}</a>
                <span class="text-xs {{ $beo->distributed_date ? 'text-emerald-600' : 'text-amber-500' }}">
                    {{ $beo->distributed_date ? '✓ Sent' : 'Pending' }}
                </span>
            </div>
            @empty
            <p class="text-sm text-slate-400">No BEO generated yet.</p>
            @endforelse
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-3">⚡ Quick Actions</h2>
            <div class="space-y-2">
                @if(in_array(auth()->user()->role, ['Sales','Admin']))
                    <a href="{{ route('beo.create', $event) }}"
                       class="flex items-center gap-2 w-full bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-3 py-2 rounded-lg transition">
                        📄 Generate BEO
                    </a>
                @endif
                @if(in_array(auth()->user()->role, ['Accounts','Sales','Admin']))
                    <a href="{{ route('payments.create', $event) }}"
                       class="flex items-center gap-2 w-full bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-3 py-2 rounded-lg transition">
                        💳 Record Payment
                    </a>
                @endif
                @if(in_array(auth()->user()->role, ['Sales','Admin']))
                    <a href="{{ route('events.edit', $event) }}"
                       class="flex items-center gap-2 w-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-3 py-2 rounded-lg transition">
                        ✏️ Edit Event
                    </a>
                @endif
                <a href="{{ route('calendar.index', ['start' => $event->event_date->toDateString()]) }}"
                   class="flex items-center gap-2 w-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-3 py-2 rounded-lg transition">
                    🗓 View on Calendar
                </a>
            </div>
        </div>

        {{-- Event Timeline --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-3">📌 Timeline</h2>
            <div class="space-y-2 text-xs text-slate-500">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 flex-shrink-0"></span>
                    <span>Event created: {{ $event->created_at->format('d M Y') }}</span>
                </div>
                @foreach($event->beos as $beo)
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#14b8a6] flex-shrink-0"></span>
                    <span>BEO {{ $beo->beo_number }} generated: {{ $beo->generated_date?->format('d M Y') ?? '—' }}</span>
                </div>
                @if($beo->distributed_date)
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-400 flex-shrink-0"></span>
                    <span>BEO distributed: {{ $beo->distributed_date->format('d M Y') }}</span>
                </div>
                @endif
                @endforeach
                @foreach($event->payments->where('status', '!=', 'Pending') as $p)
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-violet-400 flex-shrink-0"></span>
                    <span>Payment ({{ $p->payment_type }}) RM {{ number_format($p->amount, 2) }}</span>
                </div>
                @endforeach
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full {{ $event->event_date->isFuture() ? 'bg-slate-300' : 'bg-slate-500' }} flex-shrink-0"></span>
                    <span>Event date: {{ $event->event_date->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
