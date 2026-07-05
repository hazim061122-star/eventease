@extends('layouts.app')
@section('title', 'Edit Event')
@section('content')

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-3xl">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-lg font-semibold text-slate-800">Edit Event — {{ $event->event_name }}</h1>
        <a href="{{ route('events.show', $event) }}" class="text-sm text-slate-500 hover:underline">← Back</a>
    </div>

    <form method="POST" action="{{ route('events.update', $event) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wide border-b border-slate-200 pb-2 mb-3">Event Details</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Event Name <span class="text-red-500">*</span></label>
                    <input type="text" name="event_name" value="{{ old('event_name', $event->event_name) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Event Type <span class="text-red-500">*</span></label>
                    <select name="event_type" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                        @foreach(['Wedding','Conference','Gala','Meeting','Dinner','Exhibition','Others'] as $type)
                            <option value="{{ $type }}" @selected(old('event_type', $event->event_type) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Event Date <span class="text-red-500">*</span></label>
                    <input type="date" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                        @foreach(['Tentative','Confirmed','Completed','Cancelled'] as $s)
                            <option value="{{ $s }}" @selected(old('status', $event->status) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Start Time <span class="text-red-500">*</span></label>
                    <input type="time" name="start_time" value="{{ old('start_time', substr($event->start_time, 0, 5)) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">End Time <span class="text-red-500">*</span></label>
                    <input type="time" name="end_time" value="{{ old('end_time', substr($event->end_time, 0, 5)) }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Venue <span class="text-red-500">*</span></label>
                    <select name="venue" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                        @foreach(['Grand Ballroom','Ballroom 1','Ballroom 2','Meeting Room 1','Meeting Room 2'] as $v)
                            <option value="{{ $v }}" @selected(old('venue', $event->venue) === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">PAX <span class="text-red-500">*</span></label>
                    <input type="number" name="pax_number" value="{{ old('pax_number', $event->pax_number) }}" min="1" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Setup Type</label>
                    <select name="setup_type" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                        <option value="">— None —</option>
                        @foreach(['Theatre','Round Table','Classroom','Banquet','Cocktail','U-Shape'] as $st)
                            <option value="{{ $st }}" @selected(old('setup_type', $event->setup_type) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Total Package Price (RM)</label>
                    <input type="number" step="0.01" name="total_price"
                           value="{{ old('total_price', $event->total_price) }}" min="0"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]"
                           placeholder="e.g. 15000.00">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Special Requests</label>
                    <textarea name="special_requests" rows="2"
                              class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">{{ old('special_requests', $event->special_requests) }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-5 py-2 rounded-lg">Update Event</button>
            <a href="{{ route('events.show', $event) }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-5 py-2 rounded-lg">Cancel</a>
            @if(auth()->user()->role === 'Admin')
            <form method="POST" action="{{ route('events.destroy', $event) }}" class="ml-auto"
                  onsubmit="return confirm('Delete this event? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 text-sm font-medium px-4 py-2 rounded-lg">Delete Event</button>
            </form>
            @endif
        </div>
    </form>
</div>

@endsection
