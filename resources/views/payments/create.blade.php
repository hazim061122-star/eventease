@extends('layouts.app')
@section('title', 'Add Payment')
@section('content')

@php
    $event->load('payments');
    $totalPaid      = $event->payments->whereIn('status', ['Received','Verified'])->sum('amount');
    $totalPending   = $event->payments->where('status', 'Pending')->sum('amount');
    $totalPrice     = (float) ($event->total_price ?? 0);
    $outstanding    = $totalPrice > 0 ? max(0, $totalPrice - $totalPaid) : null;
    $paymentPercent = ($totalPrice > 0) ? min(100, round(($totalPaid / $totalPrice) * 100)) : 0;
@endphp

<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-4">
            <div>
            <h1 class="text-lg font-semibold text-slate-800">Add Payment</h1>
            <p class="text-sm text-slate-500">{{ $event->event_name }} · {{ $event->event_date->format('d M Y') }}</p>
        </div>
        <a href="{{ route('events.show', $event) }}" class="text-sm text-slate-500 hover:underline">← Back to Event</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- Left: Form --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-4">Payment Details</h2>
            <form method="POST" action="{{ route('payments.store', $event) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Payment Type <span class="text-red-500">*</span></label>
                    <select name="payment_type" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                        @foreach(['Deposit','LO','LOU','Partial','Full'] as $type)
                            <option value="{{ $type }}" @selected(old('payment_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-slate-400 mt-1">Deposit = first payment · LO = Letter of Offer · LOU = Letter of Undertaking · Partial = part payment · Full = complete settlement</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Amount (RM) <span class="text-red-500">*</span>
                        @if($outstanding !== null)
                            <span class="text-slate-400 font-normal ml-1">— outstanding: RM {{ number_format($outstanding, 2) }}</span>
                        @endif
                    </label>
                    <input type="number" step="0.01" name="amount"
                           value="{{ old('amount') }}"
                           required min="0.01"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]"
                           placeholder="0.00">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Reference Number</label>
                    <input type="text" name="reference_number" value="{{ old('reference_number') }}"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]"
                           placeholder="e.g. TXN-20261201-001">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Received Date
                        <span class="text-slate-400 font-normal">(leave blank = Pending)</span>
                    </label>
                    <input type="date" name="received_date" value="{{ old('received_date', now()->toDateString()) }}"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Notes</label>
                    <textarea name="notes" rows="2"
                              class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]"
                              placeholder="Optional notes...">{{ old('notes') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Due Date <span class="text-slate-400">(for overdue reminders)</span></label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="flex gap-2 pt-1">
                    <button type="submit" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-5 py-2 rounded-lg">Save Payment</button>
                    <a href="{{ route('events.show', $event) }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-5 py-2 rounded-lg">Cancel</a>
                </div>
            </form>
        </div>

        {{-- Right: Payment summary for this event --}}
        <div class="space-y-4">

            {{-- Balance card --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <h2 class="text-sm font-semibold text-slate-600 mb-3">💳 Payment Balance</h2>

                @if($totalPrice > 0)
                    <div class="space-y-2 text-sm mb-3">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Total Package Price</span>
                            <span class="font-semibold text-slate-800">RM {{ number_format($totalPrice, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Total Paid</span>
                            <span class="font-semibold text-emerald-600">RM {{ number_format($totalPaid, 2) }}</span>
                        </div>
                        @if($totalPending > 0)
                        <div class="flex justify-between">
                            <span class="text-slate-500">Pending (unconfirmed)</span>
                            <span class="font-semibold text-amber-600">RM {{ number_format($totalPending, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between border-t border-slate-100 pt-2">
                            <span class="font-semibold text-slate-600">Outstanding Balance</span>
                            <span class="font-bold text-lg {{ $outstanding <= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                RM {{ number_format($outstanding, 2) }}
                            </span>
                        </div>
                    </div>

                    {{-- Progress bar --}}
                    <div class="w-full bg-slate-100 rounded-full h-3 mb-1">
                        <div class="{{ $paymentPercent >= 100 ? 'bg-emerald-500' : 'bg-[#14b8a6]' }} h-3 rounded-full transition-all"
                             style="width: {{ $paymentPercent }}%"></div>
                    </div>
                    <p class="text-xs text-slate-400">
                        {{ $paymentPercent }}% paid
                        @if($paymentPercent >= 100) · 🎉 Fully settled! @endif
                    </p>
                @else
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-xs text-amber-700">
                        ⚠ No total package price set for this event. <a href="{{ route('events.edit', $event) }}" class="underline font-medium">Set it now →</a>
                    </div>
                @endif
            </div>

            {{-- Existing payments list --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <h2 class="text-sm font-semibold text-slate-600 mb-3">Payment History</h2>
                @forelse($event->payments->sortByDesc('created_at') as $p)
                <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0 text-sm">
                    <div>
                        <p class="font-medium text-slate-700">{{ $p->payment_type }}</p>
                        <p class="text-xs text-slate-400">
                            {{ $p->received_date?->format('d M Y') ?? 'No date' }}
                            @if($p->reference_number) · {{ $p->reference_number }} @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-slate-800">RM {{ number_format($p->amount, 2) }}</p>
                        <span class="text-xs px-1.5 py-0.5 rounded font-medium
                            {{ $p->status === 'Verified' ? 'bg-emerald-100 text-emerald-700' :
                               ($p->status === 'Received' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ $p->status }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-400">No payments recorded yet.</p>
                @endforelse
            </div>

        </div>
    </div>
</div>

@endsection
