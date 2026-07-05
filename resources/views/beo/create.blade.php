@extends('layouts.app')
@section('title', 'Generate BEO')
@section('content')

@php
    $startTime = substr($event->start_time, 0, 5);
    $endTime   = substr($event->end_time,   0, 5);
@endphp

<div class="max-w-3xl">
    <h1 class="text-xl font-semibold text-slate-800 mb-4">Generate BEO — {{ $event->event_name }}</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Left: Event summary (read-only) -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-3">Event Summary</h2>
            <table class="w-full text-sm">
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500 w-2/5">Event</td><td class="py-1.5 font-medium">{{ $event->event_name }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Type</td><td class="py-1.5">{{ $event->event_type }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Date</td><td class="py-1.5">{{ $event->event_date->format('d F Y (l)') }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Time</td><td class="py-1.5">{{ $startTime }} – {{ $endTime }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Venue</td><td class="py-1.5">{{ $event->venue }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">PAX</td><td class="py-1.5">{{ $event->pax_number }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Setup</td><td class="py-1.5">{{ $event->setup_type ?? '—' }}</td></tr>
                <tr class="border-b border-slate-100"><td class="py-1.5 text-slate-500">Client</td><td class="py-1.5">{{ $event->client->client_name ?? '—' }}</td></tr>
                <tr><td class="py-1.5 text-slate-500">Contact</td><td class="py-1.5">{{ $event->client->phone_number ?? '—' }}</td></tr>
            </table>
        </div>

        <!-- Right: BEO options -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-600 mb-3">BEO Options</h2>

            <form method="POST" action="{{ route('beo.store', $event) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                @if($errors->any())
                    <div class="bg-red-50 border border-red-300 text-red-700 px-3 py-2 rounded text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Special Notes -->
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Special Notes / Instructions</label>
                    <textarea name="special_notes" rows="3" placeholder="e.g. VIP table setup, dietary requirements, AV equipment list..."
                              class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">{{ old('special_notes') }}</textarea>
                </div>

                <!-- Attachments -->
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Attachments <span class="text-slate-400 font-normal">(photos, floor plans, docs — max 5MB each)</span></label>
                    <div id="drop-zone"
                         class="border-2 border-dashed border-slate-300 rounded-lg p-4 text-center cursor-pointer hover:border-[#14b8a6] transition"
                         onclick="document.getElementById('file-input').click()"
                         ondragover="event.preventDefault(); this.classList.add('border-[#14b8a6]')"
                         ondragleave="this.classList.remove('border-[#14b8a6]')"
                         ondrop="handleDrop(event)">
                        <p class="text-slate-400 text-sm">📎 Click or drag & drop files here</p>
                        <p class="text-slate-300 text-xs mt-1">JPG, PNG, PDF, DOC, DOCX accepted</p>
                    </div>
                    <input type="file" id="file-input" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                           class="hidden" onchange="previewFiles(this.files)">
                    <ul id="file-list" class="mt-2 space-y-1 text-xs text-slate-600"></ul>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit"
                            class="flex-1 bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium py-2.5 rounded-lg transition">
                        Generate BEO PDF
                    </button>
                    <a href="{{ route('events.show', $event) }}"
                       class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-4 py-2.5 rounded-lg">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewFiles(files) {
        const list = document.getElementById('file-list');
        list.innerHTML = '';
        [...files].forEach((f, i) => {
            const li = document.createElement('li');
            li.className = 'flex items-center gap-2 bg-slate-50 border border-slate-200 rounded px-2 py-1';
            const icon = f.type.startsWith('image/') ? '🖼' : (f.type === 'application/pdf' ? '📄' : '📎');
            li.innerHTML = `<span>${icon}</span><span class="flex-1 truncate">${f.name}</span><span class="text-slate-400">${(f.size/1024).toFixed(0)} KB</span>`;
            list.appendChild(li);
        });
    }

    function handleDrop(e) {
        e.preventDefault();
        document.getElementById('drop-zone').classList.remove('border-[#14b8a6]');
        const input = document.getElementById('file-input');
        const dt = new DataTransfer();
        [...e.dataTransfer.files].forEach(f => dt.items.add(f));
        input.files = dt.files;
        previewFiles(dt.files);
    }
</script>

@endsection
