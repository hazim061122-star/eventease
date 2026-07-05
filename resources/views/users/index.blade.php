@extends('layouts.app')
@section('title', 'User Management')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">User Management</h1>
    <a href="{{ route('users.create') }}" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-4 py-2 rounded-lg">+ Add User</a>
</div>

@php $pendingCount = \App\Models\User::where('is_active', false)->count(); @endphp
@if($pendingCount > 0)
<div class="mb-4 bg-amber-50 border border-amber-300 text-amber-800 px-4 py-3 rounded-lg text-sm flex items-center justify-between">
    <span>⚠ <strong>{{ $pendingCount }} account(s)</strong> pending activation from self-registration.</span>
    <a href="{{ route('users.index', ['status' => 'inactive']) }}" class="text-amber-700 font-semibold hover:underline">Show pending →</a>
</div>
@endif

{{-- Summary badges --}}
<div class="flex gap-3 mb-4 flex-wrap">
    @php
        $roleCounts = \App\Models\User::where('is_active', true)->selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');
        $roleColors = ['GM' => 'bg-violet-100 text-violet-700', 'Sales' => 'bg-blue-100 text-blue-700', 'Operations' => 'bg-amber-100 text-amber-700', 'Accounts' => 'bg-emerald-100 text-emerald-700', 'Admin' => 'bg-red-100 text-red-700', 'Customer' => 'bg-cyan-100 text-cyan-700'];
    @endphp
    @foreach($roleColors as $r => $cls)
        @if(($roleCounts[$r] ?? 0) > 0)
        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $cls }}">
            {{ $r }}: {{ $roleCounts[$r] }}
        </span>
        @endif
    @endforeach
    <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
        Total Active: {{ $roleCounts->sum() }}
    </span>
</div>

<form method="GET" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4 flex gap-3 flex-wrap">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, username or email..."
           class="border border-slate-300 rounded-lg px-3 py-2 text-sm flex-1 min-w-[180px] focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
    <select name="role" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
        <option value="">All Roles</option>
        @foreach(['GM','Sales','Operations','Accounts','Admin','Customer'] as $r)
            <option value="{{ $r }}" @selected(request('role') === $r)>{{ $r }}</option>
        @endforeach
    </select>
    <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
        <option value="">All Status</option>
        <option value="active" @selected(request('status') === 'active')>Active</option>
        <option value="inactive" @selected(request('status') === 'inactive')>Inactive / Pending</option>
    </select>
    <button class="bg-slate-700 hover:bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Filter</button>
    @if(request('search') || request('role') || request('status'))
        <a href="{{ route('users.index') }}" class="text-sm text-slate-500 hover:underline self-center">Clear</a>
    @endif
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2 px-4">Username</th>
                <th class="py-2 px-4">Full Name</th>
                <th class="py-2 px-4">Email</th>
                <th class="py-2 px-4">Role</th>
                <th class="py-2 px-4">Department</th>
                <th class="py-2 px-4">Status</th>
                <th class="py-2 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
            <tr class="border-b border-slate-100 hover:bg-slate-50 {{ !$u->is_active ? 'bg-amber-50/40' : '' }}">
                <td class="py-2 px-4 font-medium text-slate-700">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-[#1e3a5f] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($u->full_name, 0, 1)) }}
                        </span>
                        {{ $u->username }}
                    </div>
                </td>
                <td class="py-2 px-4">
                    {{ $u->full_name }}
                    @if(!$u->is_active)
                        <span class="ml-1 text-xs text-amber-600 font-medium">⏳ Pending</span>
                    @endif
                </td>
                <td class="py-2 px-4 text-slate-500 text-xs">{{ $u->email ?? '—' }}</td>
                <td class="py-2 px-4">
                    @php
                        $rc = ['GM' => 'bg-violet-100 text-violet-700', 'Sales' => 'bg-blue-100 text-blue-700', 'Operations' => 'bg-amber-100 text-amber-700', 'Accounts' => 'bg-emerald-100 text-emerald-700', 'Admin' => 'bg-red-100 text-red-700', 'Customer' => 'bg-cyan-100 text-cyan-700'];
                    @endphp
                    <span class="px-2 py-0.5 rounded text-xs font-medium {{ $rc[$u->role] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ $u->role }}
                    </span>
                </td>
                <td class="py-2 px-4 text-slate-500 text-xs">{{ $u->department ?? '—' }}</td>
                <td class="py-2 px-4">
                    <span class="px-2 py-0.5 rounded text-xs font-medium {{ $u->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $u->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="py-2 px-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('users.edit', $u) }}" class="text-[#14b8a6] hover:underline text-xs">Edit</a>
                        <span class="text-slate-300">|</span>
                        <form method="POST" action="{{ route('users.toggle', $u) }}" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="text-xs {{ $u->is_active ? 'text-red-500 hover:underline' : 'text-emerald-600 font-semibold hover:underline' }}">
                                {{ $u->is_active ? 'Disable' : 'Activate' }}
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="py-10 text-center">
                    <p class="text-2xl mb-2">👥</p>
                    <p class="text-slate-400 text-sm">No users found.</p>
                    <a href="{{ route('users.create') }}" class="text-xs text-[#14b8a6] hover:underline mt-1 inline-block">+ Add first user</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>

@endsection
