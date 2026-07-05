@extends('layouts.app')
@section('title', $beo->beo_number)
@section('content')

@php
    $startTime = substr($beo->event->start_time, 0, 5);
    $endTime   = substr($beo->event->end_time,   0, 5);
    $totalPrice = (float) ($beo->event->total_price ?? 0);
    $totalPaid = $beo->event->totalPaid();
    $totalPending = $beo->event->payments->where('status', 'Pending')->sum('amount');
    $outstanding = $beo->event->outstandingBalance();
    $paymentPercent = $beo->event->paymentPercent();
@endphp

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">{{ $beo->beo_number }}</h1>
    <div class="flex gap-2">
        <a href="{{ route('beo.download', $beo) }}"
           class="bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg">⬇ Download PDF</a>
        @if(!$beo->distributed_date && in_array(auth()->user()->role, ['Sales','Admin']))
            <a href="{{ route('beo.distribute', $beo) }}"
               class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-4 py-2 rounded-lg">Distribute →</a>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Event Details -->
    <div class="md:col-span-2 space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-3">Event Details</h2>
            <table class="w-full text-sm">
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500 w-1/3">Event</td><td class="py-1.5 font-medium">{{ $beo->event->event_name }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Client</td><td class="py-1.5">{{ $beo->event->client->client_name ?? '—' }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Date</td><td class="py-1.5">{{ $beo->event->event_date->format('d M Y') }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Time</td><td class="py-1.5">{{ $startTime }} – {{ $endTime }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Venue</td><td class="py-1.5">{{ $beo->event->venue }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">PAX</td><td class="py-1.5">{{ $beo->event->pax_number }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Generated</td><td class="py-1.5">{{ $beo->generated_date?->format('d M Y, H:i') ?? '—' }}</td></tr>
                <tr><td class="py-1.5 text-slate-500">Distributed</td><td class="py-1.5">
                    @if($beo->distributed_date)
                        {{ $beo->distributed_date->format('d M Y, H:i') }}
                        @if($beo->distributor) <span class="text-slate-400">by {{ $beo->distributor->full_name }}</span> @endif
                    @else
                        <span class="text-amber-600">Not yet distributed</span>
                    @endif
                </td></tr>
            </table>
        </div>

        @if(in_array(auth()->user()->role, ['Accounts','Sales','GM','Admin']))
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-slate-600">Payment Balance</h2>
                @if(in_array(auth()->user()->role, ['Accounts','Sales','Admin']))
                    <a href="{{ route('payments.create', $beo->event) }}" class="text-xs text-[#14b8a6] hover:underline font-medium">+ Add Payment</a>
                @endif
            </div>

            @if($totalPrice > 0)
                <div class="grid grid-cols-2 gap-3 text-sm mb-3">
                    <div>
                        <p class="text-xs text-slate-400">Total Package</p>
                        <p class="font-semibold text-slate-800">RM {{ number_format($totalPrice, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Paid</p>
                        <p class="font-semibold text-emerald-600">RM {{ number_format($totalPaid, 2) }}</p>
                    </div>
                    @if($totalPending > 0)
                    <div>
                        <p class="text-xs text-slate-400">Pending</p>
                        <p class="font-semibold text-amber-600">RM {{ number_format($totalPending, 2) }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-xs text-slate-400">Outstanding</p>
                        <p class="font-semibold {{ $outstanding > 0 ? 'text-red-500' : 'text-emerald-600' }}">RM {{ number_format($outstanding, 2) }}</p>
                    </div>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-2">
                    <div class="{{ $paymentPercent >= 100 ? 'bg-emerald-500' : 'bg-[#14b8a6]' }} h-2 rounded-full transition-all"
                         style="width: {{ $paymentPercent }}%"></div>
                </div>
                <p class="text-xs text-slate-400 mt-1">{{ $paymentPercent }}% paid</p>
            @else
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-xs text-amber-700">
                    No total package price set for this event, so the remaining balance cannot be calculated yet.
                </div>
            @endif
        </div>
        @endif

        @if($beo->special_notes)
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <h2 class="text-sm font-semibold text-amber-700 mb-1">Special Notes</h2>
            <p class="text-sm text-amber-800">{{ $beo->special_notes }}</p>
        </div>
        @endif

        <!-- Attachments -->
        @if($beo->attachments && count($beo->attachments))
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-3">Attachments ({{ count($beo->attachments) }})</h2>
            <div class="grid grid-cols-2 gap-3">
                @foreach($beo->attachments as $i => $att)
                @php
                    $isImage = str_starts_with($att['mime'] ?? '', 'image/');
                    $icon = $isImage ? '🖼' : (($att['mime'] ?? '') === 'application/pdf' ? '📄' : '📎');
                @endphp
                <div class="border border-slate-200 rounded-lg p-3 flex items-center gap-3">
                    @if($isImage)
                        <img src="{{ Storage::disk('public')->url($att['path']) }}" alt="{{ $att['original_name'] }}"
                             class="w-12 h-12 object-cover rounded">
                    @else
                        <span class="text-2xl">{{ $icon }}</span>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-slate-700 truncate">{{ $att['original_name'] }}</p>
                        <a href="{{ route('beo.attachment', [$beo, $i]) }}"
                           class="text-xs text-[#14b8a6] hover:underline">Download</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Right: Readiness -->
    <div class="space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-3">Department Readiness</h2>
            @forelse($beo->readiness as $r)
            <div class="flex justify-between items-center py-2 border-b border-slate-100 text-sm">
                <span class="text-slate-700">{{ $r->department }}</span>
                <span class="px-2 py-0.5 rounded text-xs font-medium
                    {{ in_array($r->status, ['Ready','Confirmed']) ? 'bg-emerald-100 text-emerald-700' : ($r->status === 'Need Changes' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                    {{ $r->status }}
                </span>
            </div>
            @empty
            <p class="text-sm text-slate-400">Not yet distributed.</p>
            @endforelse

            @if($beo->distributed_departments)
                <p class="text-xs text-slate-400 mt-3">Sent to: {{ implode(', ', $beo->distributed_departments) }}</p>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-2">Quick Links</h2>
            <div class="space-y-2 text-sm">
                <a href="{{ route('events.show', $beo->event) }}" class="block text-[#14b8a6] hover:underline">→ View Event</a>
                <a href="{{ route('beo.index') }}" class="block text-slate-500 hover:underline">← Back to BEO List</a>
            </div>
        </div>
    </div>

</div>

@endsection
