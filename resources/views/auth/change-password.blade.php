@extends('layouts.app')
@section('title', 'Change Password')
@section('content')

<div class="max-w-md">
    <h1 class="text-xl font-semibold text-slate-800 mb-4">Change Password</h1>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
        <form method="POST" action="{{ route('change-password.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Current Password</label>
                <div class="relative">
                    <input type="password" name="current_password" id="cp1" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                    <button type="button" onclick="togglePassword('cp1', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">👁</button>
                </div>
                @error('current_password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">New Password <span class="text-slate-400 font-normal text-xs">(min. 8 characters)</span></label>
                <div class="relative">
                    <input type="password" name="password" id="cp2" required minlength="8"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                    <button type="button" onclick="togglePassword('cp2', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">👁</button>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="cp3" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                    <button type="button" onclick="togglePassword('cp3', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">👁</button>
                </div>
            </div>
            <button type="submit"
                    class="w-full bg-[#14b8a6] hover:bg-[#0d9488] text-white font-medium py-2.5 rounded-lg transition">
                Update Password
            </button>
        </form>
    </div>
</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') { input.type = 'text'; btn.textContent = '🙈'; }
        else { input.type = 'password'; btn.textContent = '👁'; }
    }
</script>

@endsection
