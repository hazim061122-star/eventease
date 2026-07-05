<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - EventEase</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-sm bg-white rounded-xl shadow-md border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-[#1e3a5f]">Reset Password</h1>
            <p class="text-sm text-slate-500 mt-1">Enter your username and full name to verify identity</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 px-3 py-2 rounded text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('forgot-password.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Full Name <span class="text-slate-400 font-normal">(as registered)</span></label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">New Password</label>
                <div class="relative">
                    <input type="password" name="password" id="pw1" required minlength="8"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                    <button type="button" onclick="togglePassword('pw1', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">👁</button>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="pw2" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                    <button type="button" onclick="togglePassword('pw2', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">👁</button>
                </div>
            </div>
            <button type="submit"
                    class="w-full bg-[#14b8a6] hover:bg-[#0d9488] text-white font-medium py-2.5 rounded-lg transition">
                Reset Password
            </button>
            <div class="text-center">
                <a href="{{ route('login') }}" class="text-sm text-slate-500 hover:underline">← Back to login</a>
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
</body>
</html>
