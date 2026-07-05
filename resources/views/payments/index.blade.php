@extends('layouts.app')
@section('title', 'Payments')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">Payment Management</h1>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-3 gap-4 mb-4">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">⏳</div>
        <div>
            <p class="text-xs text-slate-500">Pending</p>
            <p class="text-lg font-bold text-amber-600">RM {{ number_format($totalPending, 2) }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">✅</div>
        <div>
            <p class="text-xs text-slate-500">Received</p>
            <p class="text-lg font-bold text-emerald-600">RM {{ number_format($totalReceived, 2) }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-600">💳</div>
        <div>
            <p class="text-xs text-slate-500">Recorded Payments</p>
            <p class="text-lg font-bold text-slate-800">RM {{ number_format($totalInvoiced, 2) }}</p>
        </div>
    </div>
</div>

<form method="GET" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4 flex gap-3 flex-wrap">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by event or client name..."
           class="border border-slate-300 rounded-lg px-3 py-2 text-sm flex-1 min-w-[180px] focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
        <option value="">All Status</option>
        @foreach(['Pending','Received','Verified'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <button class="bg-slate-700 hover:bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Filter</button>
    @if(request('search') || request('status'))
        <a href="{{ route('payments.index') }}" class="text-sm text-slate-500 hover:underline self-center">Clear</a>
    @endif
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2 px-4">Event Date</th>
                <th class="py-2 px-4">Client</th>
                <th class="py-2 px-4">Event</th>
                <th class="py-2 px-4">Type</th>
                <th class="py-2 px-4">Amount (RM)</th>
                <th class="py-2 px-4">Event Balance</th>
                <th class="py-2 px-4">Ref No.</th>
                <th class="py-2 px-4">Status</th>
                @if(in_array(auth()->user()->role, ['Accounts','Admin']))
                <th class="py-2 px-4">Update</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            @php
                $eventTotalPrice = (float) ($payment->event->total_price ?? 0);
                $eventOutstanding = $payment->event->outstandingBalance();
                $eventPaymentPercent = $payment->event->paymentPercent();
            @endphp
            <tr class="border-b border-slate-100 hover:bg-slate-50">
                <td class="py-2 px-4 text-slate-500 whitespace-nowrap">{{ $payment->event->event_date?->format('d M Y') ?? '—' }}</td>
                <td class="py-2 px-4 font-medium text-slate-700">{{ $payment->event->client->client_name ?? '—' }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $payment->event->event_name ?? '—' }}</td>
                <td class="py-2 px-4 text-slate-600">{{ $payment->payment_type }}</td>
                <td class="py-2 px-4 font-semibold text-slate-800">{{ number_format($payment->amount, 2) }}</td>
                <td class="py-2 px-4">
                    @if($eventTotalPrice > 0)
                        <div class="text-xs">
                            <p class="font-semibold {{ $eventOutstanding > 0 ? 'text-red-500' : 'text-emerald-600' }}">
                                RM {{ number_format($eventOutstanding, 2) }}
                            </p>
                            <p class="text-slate-400">{{ $eventPaymentPercent }}% paid</p>
                        </div>
                    @else
                        <span class="text-xs text-amber-600">No total set</span>
                    @endif
                </td>
                <td class="py-2 px-4 text-slate-500">{{ $payment->reference_number ?? '—' }}</td>
                <td class="py-2 px-4">
                    <span class="px-2 py-0.5 rounded text-xs font-medium
                        {{ $payment->status === 'Verified' ? 'bg-emerald-100 text-emerald-700' :
                           ($payment->status === 'Received' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                        {{ $payment->status }}
                    </span>
                </td>
                @if(in_array(auth()->user()->role, ['Accounts','Admin']))
                <td class="py-2 px-4">
                    <form method="POST" action="{{ route('payments.status', $payment) }}">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()"
                                class="text-xs border border-slate-300 rounded-lg px-1.5 py-1 focus:outline-none focus:ring-1 focus:ring-[#14b8a6]">
                            @foreach(['Pending','Received','Verified'] as $s)
                                <option value="{{ $s }}" @selected($payment->status === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                @endif
            </tr>
            @empty
            <tr><td colspan="9" class="py-8 text-center text-slate-400">No payments found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $payments->links() }}</div>

@endsection
