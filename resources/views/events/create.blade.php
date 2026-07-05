@extends('layouts.app')
@section('title', 'Create Event')
@section('content')

<div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 max-w-3xl">
    <h1 class="text-lg font-semibold text-slate-800 mb-4">Create New Event</h1>

    <form method="POST" action="{{ route('events.store') }}" class="space-y-6">
        @csrf

        {{-- Event Details --}}
        <div>
            <h2 class="text-sm font-semibold text-slate-600 border-b border-slate-200 pb-2 mb-3">Event Details</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Event Name <span class="text-red-500">*</span></label>
                    <input type="text" name="event_name" value="{{ old('event_name') }}" required
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Event Type <span class="text-red-500">*</span></label>
                    <select name="event_type" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                        <option value="">Select type</option>
                        @foreach(['Wedding','Conference','Gala','Meeting','Dinner','Exhibition','Others'] as $type)
                            <option value="{{ $type }}" @selected(old('event_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Event Date <span class="text-red-500">*</span></label>
                    <input type="date" name="event_date" value="{{ old('event_date') }}" required
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">PAX <span class="text-red-500">*</span></label>
                    <input type="number" name="pax_number" value="{{ old('pax_number') }}" min="1" required
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Start Time <span class="text-red-500">*</span></label>
                    <input type="time" name="start_time" value="{{ old('start_time') }}" required
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">End Time <span class="text-red-500">*</span></label>
                    <input type="time" name="end_time" value="{{ old('end_time') }}" required
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Venue <span class="text-red-500">*</span></label>
                    <select name="venue" required class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                        <option value="">Select venue</option>
                        @foreach(['Grand Ballroom','Ballroom 1','Ballroom 2','Meeting Room 1','Meeting Room 2'] as $v)
                            <option value="{{ $v }}" @selected(old('venue') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Setup Type</label>
                    <select name="setup_type" class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                        <option value="">Select setup</option>
                        @foreach(['Theatre','Round Table','Classroom','Banquet','Cocktail','U-Shape'] as $st)
                            <option value="{{ $st }}" @selected(old('setup_type') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">
                        Total Package Price (RM)
                        <span class="text-slate-400 font-normal">— agreed contract value</span>
                    </label>
                    <input type="number" step="0.01" name="total_price" value="{{ old('total_price') }}" min="0"
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]"
                           placeholder="e.g. 15000.00">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Special Requests</label>
                    <textarea name="special_requests" rows="2"
                              class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">{{ old('special_requests') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Client Info --}}
        <div>
            <h2 class="text-sm font-semibold text-slate-600 border-b border-slate-200 pb-2 mb-3">Client Information</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Client Name <span class="text-red-500">*</span></label>
                    <input type="text" name="client_name" value="{{ old('client_name') }}" required
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person') }}"
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-5 py-2 rounded-lg">Save Event</button>
            <a href="{{ route('events.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-5 py-2 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

@endsection
