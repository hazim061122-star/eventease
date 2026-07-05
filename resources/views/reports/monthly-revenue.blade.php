@extends('layouts.app')
@section('title', 'Monthly Revenue')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">Monthly Revenue by Sales Person</h1>
    <a href="{{ route('reports.monthly-revenue', ['month' => $start->format('Y-m'), 'export' => 1]) }}"
       class="bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg">⬇ Export PDF</a>
</div>

<form method="GET" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4 flex gap-3">
    <input type="month" name="month" value="{{ $start->format('Y-m') }}"
           class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    <button class="bg-slate-700 hover:bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">View</button>
</form>

<p class="text-sm text-slate-500 mb-3">Period: <strong>{{ $start->format('d M Y') }}</strong> — <strong>{{ $end->format('d M Y') }}</strong></p>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-4">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2 px-4">Sales Person</th>
                <th class="py-2 px-4 text-right">Revenue (RM)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($revenueBySales as $name => $amount)
            <tr class="border-b border-slate-100 hover:bg-slate-50">
                <td class="py-2 px-4 font-medium text-slate-700">{{ $name }}</td>
                <td class="py-2 px-4 text-right font-semibold text-emerald-700">{{ number_format($amount, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="2" class="py-8 text-center text-slate-400">No revenue recorded for this period.</td></tr>
            @endforelse
        </tbody>
        @if($revenueBySales->count())
        <tfoot class="bg-slate-50 border-t-2 border-slate-200">
            <tr>
                <td class="py-2 px-4 font-semibold text-slate-700">Total</td>
                <td class="py-2 px-4 text-right font-bold text-slate-800">{{ number_format($revenueBySales->sum(), 2) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>

@endsection
