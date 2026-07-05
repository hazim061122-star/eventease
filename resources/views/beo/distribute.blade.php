@extends('layouts.app')
@section('title', 'Distribute BEO')
@section('content')

<div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
    <h1 class="text-lg font-semibold text-slate-800 mb-4">Distribute BEO — {{ $beo->beo_number }}</h1>

    @php
        $startTime = substr($beo->event->start_time, 0, 5);
        $endTime   = substr($beo->event->end_time,   0, 5);
    @endphp

    <div class="grid grid-cols-2 gap-8">
        <!-- Left: Event Summary -->
        <div>
            <h2 class="text-sm font-semibold text-slate-600 mb-3">Event Summary</h2>
            <table class="w-full text-sm">
                <tr class="border-b border-slate-100"><td class="py-2 text-slate-500 w-1/3">Event Name</td><td class="py-2 font-medium">{{ $beo->event->event_name }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">BEO Number</td><td class="py-2">{{ $beo->beo_number }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Event Date</td><td class="py-2">{{ $beo->event->event_date->format('d F Y (l)') }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Time</td><td class="py-2">{{ $startTime }} - {{ $endTime }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Venue</td><td class="py-2">{{ $beo->event->venue }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">PAX</td><td class="py-2">{{ $beo->event->pax_number }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Setup</td><td class="py-2">{{ $beo->event->setup_type ?? '-' }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-2 text-slate-500">Client</td><td class="py-2">{{ $beo->event->client->client_name ?? '-' }}</td></tr>
                <tr><td class="py-2 text-slate-500">Contact</td><td class="py-2">{{ $beo->event->client->phone_number ?? '-' }}</td></tr>
            </table>
            <a href="{{ route('beo.download', $beo) }}" class="inline-block mt-4 text-sm text-[#14b8a6] hover:underline">⬇ Download BEO PDF</a>
        </div>

        <!-- Right: Distribute to Departments -->
        <div>
            <h2 class="text-sm font-semibold text-slate-600 mb-3">Distribute to Departments</h2>
            <p class="text-xs text-slate-500 mb-3">Select the departments that should receive this BEO:</p>
            <form method="POST" action="{{ route('beo.distribute.submit', $beo) }}">
                @csrf
                @if($errors->any())
                    <div class="mb-3 text-sm text-red-600">Please select at least one department.</div>
                @endif
                <div class="space-y-2">
                    @foreach($departments as $dept)
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="checkbox" name="departments[]" value="{{ $dept }}" checked
                                   class="rounded border-slate-300 text-[#14b8a6] focus:ring-[#14b8a6]">
                            {{ $dept }}
                        </label>
                    @endforeach
                </div>
                <div class="flex gap-2 mt-5">
                    <button type="submit" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-4 py-2 rounded">Distribute BEO</button>
                    <a href="{{ route('beo.show', $beo) }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-4 py-2 rounded">Skip</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
