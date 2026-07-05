@extends('layouts.app')
@section('title', 'Add User')
@section('content')

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-lg">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-lg font-semibold text-slate-800">Add New User</h1>
        <a href="{{ route('users.index') }}" class="text-sm text-slate-500 hover:underline">← Back</a>
    </div>

    <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Username <span class="text-red-500">*</span></label>
                <input type="text" name="username" value="{{ old('username') }}" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Password <span class="text-red-500">*</span> <span class="text-slate-400 font-normal">(min. 8 characters)</span></label>
            <div class="relative">
                <input type="password" name="password" id="u-pw" required minlength="8"
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                <button type="button" onclick="togglePassword('u-pw', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">👁</button>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Role <span class="text-red-500">*</span></label>
                <select name="role" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                    <option value="">Select role</option>
                    @foreach(['GM','Sales','Operations','Accounts','Admin','Customer'] as $r)
                        <option value="{{ $r }}" @selected(old('role') === $r)>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Department</label>
                <select name="department" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                    <option value="">— None —</option>
                    @foreach(['Housekeeping','F&B','Banquet','Engineering','Security','IT','Front Office','Sales & Marketing','Finance','Management'] as $d)
                        <option value="{{ $d }}" @selected(old('department') === $d)>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex items-center gap-2 pt-1">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked
                   class="rounded border-slate-300 text-[#14b8a6]">
            <label for="is_active" class="text-sm text-slate-600">Activate account immediately</label>
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="bg-[#14b8a6] hover:bg-[#0d9488] text-white text-sm font-medium px-5 py-2 rounded-lg">Save User</button>
            <a href="{{ route('users.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium px-5 py-2 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') { input.type = 'text'; btn.textContent = '🙈'; }
        else { input.type = 'password'; btn.textContent = '👁'; }
    }
</script>

@endsection
