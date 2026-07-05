@extends('layouts.app')
@section('title', 'Audit Log')
@section('content')

<h1 class="text-xl font-semibold text-slate-800 mb-4">System Audit Log</h1>

<form method="GET" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4 flex gap-3 flex-wrap items-end">
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">User</label>
        <select name="user_id" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
            <option value="">All Users</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->username }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">Action</label>
        <select name="action" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
            <option value="">All Actions</option>
            @foreach(['CREATE','READ','UPDATE','DELETE'] as $a)
                <option value="{{ $a }}" @selected(request('action') === $a)>{{ $a }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">Table</label>
        <select name="table_name" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
            <option value="">All Tables</option>
            @foreach(['events','beos','payments','users','department_readiness','reports'] as $t)
                <option value="{{ $t }}" @selected(request('table_name') === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">From</label>
        <input type="date" name="from" value="{{ request('from') }}"
               class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">To</label>
        <input type="date" name="to" value="{{ request('to') }}"
               class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    </div>
    <button class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-4 py-2 rounded-lg">Filter</button>
    @if(request('user_id') || request('action') || request('from') || request('to') || request('table_name'))
        <a href="{{ route('audit.index') }}" class="text-sm text-slate-500 hover:underline self-center">Clear</a>
    @endif
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2 px-4">Timestamp</th>
                <th class="py-2 px-4">User</th>
                <th class="py-2 px-4">Action</th>
                <th class="py-2 px-4">Table</th>
                <th class="py-2 px-4">Record ID</th>
                <th class="py-2 px-4">IP Address</th>
                <th class="py-2 px-4">Changes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr class="border-b border-slate-100 hover:bg-slate-50">
                <td class="py-2 px-4 text-slate-500 whitespace-nowrap text-xs">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                <td class="py-2 px-4 font-medium text-slate-700">{{ $log->user->username ?? '—' }}</td>
                <td class="py-2 px-4">
                    <span class="px-2 py-0.5 rounded text-xs font-medium
                        {{ $log->action === 'CREATE' ? 'bg-emerald-100 text-emerald-700' :
                           ($log->action === 'DELETE' ? 'bg-red-100 text-red-700' :
                           ($log->action === 'UPDATE' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600')) }}">
                        {{ $log->action }}
                    </span>
                </td>
                <td class="py-2 px-4 text-slate-600">{{ $log->table_name }}</td>
                <td class="py-2 px-4 text-slate-500">{{ $log->record_id ?? '—' }}</td>
                <td class="py-2 px-4 text-slate-500 text-xs">{{ $log->ip_address ?? '—' }}</td>
                <td class="py-2 px-4">
                    @if($log->new_value || $log->old_value)
                        <button onclick="toggleChanges('log-{{ $log->id }}')"
                                class="text-xs text-[#14b8a6] hover:underline">View ▾</button>
                    @else
                        <span class="text-xs text-slate-300">—</span>
                    @endif
                </td>
            </tr>
            {{-- Expandable changes row --}}
            @if($log->new_value || $log->old_value)
            <tr id="log-{{ $log->id }}" class="hidden bg-slate-50">
                <td colspan="7" class="px-6 py-3">
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        @if($log->old_value)
                        <div>
                            <p class="font-semibold text-red-600 mb-1">Before</p>
                            <pre class="bg-red-50 border border-red-100 rounded p-2 text-red-700 overflow-x-auto text-[11px] whitespace-pre-wrap">{{ is_array($log->old_value) ? json_encode($log->old_value, JSON_PRETTY_PRINT) : $log->old_value }}</pre>
                        </div>
                        @endif
                        @if($log->new_value)
                        <div>
                            <p class="font-semibold text-emerald-600 mb-1">After</p>
                            <pre class="bg-emerald-50 border border-emerald-100 rounded p-2 text-emerald-700 overflow-x-auto text-[11px] whitespace-pre-wrap">{{ is_array($log->new_value) ? json_encode($log->new_value, JSON_PRETTY_PRINT) : $log->new_value }}</pre>
                        </div>
                        @endif
                    </div>
                </td>
            </tr>
            @endif
            @empty
            <tr>
                <td colspan="7" class="py-10 text-center">
                    <p class="text-2xl mb-2">📋</p>
                    <p class="text-slate-400 text-sm">No audit records found.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $logs->links() }}</div>

<script>
    function toggleChanges(id) {
        const row = document.getElementById(id);
        row.classList.toggle('hidden');
        const btn = row.previousElementSibling.querySelector('button');
        if (btn) btn.textContent = row.classList.contains('hidden') ? 'View ▾' : 'Hide ▴';
    }
</script>

@endsection
