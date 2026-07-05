@extends('layouts.app')
@section('title', 'Notifications')
@section('content')

<div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold text-slate-800">Notifications</h1>
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button class="text-sm text-[#14b8a6] hover:underline">Mark all as read</button>
    </form>
</div>

<div class="space-y-2">
    @forelse($notifications as $n)
    <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-4 flex items-center justify-between {{ !$n->is_read ? 'border-l-4 border-l-[#14b8a6]' : '' }}">
        <div>
            <p class="text-sm font-medium text-slate-700">{{ $n->type }}</p>
            <p class="text-sm text-slate-600">{{ $n->message }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
        </div>
        @if(!$n->is_read)
        <form method="POST" action="{{ route('notifications.read', $n) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="text-xs text-[#14b8a6] hover:underline">Mark read</button>
        </form>
        @endif
    </div>
    @empty
    <p class="text-slate-400 text-sm">No notifications.</p>
    @endforelse
</div>

<div class="mt-4">{{ $notifications->links() }}</div>

@endsection
