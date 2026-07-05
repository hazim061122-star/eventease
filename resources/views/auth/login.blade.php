<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EventEase</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-sm bg-white rounded-xl shadow-md border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-[#1e3a5f]">EventEase</h1>
            <p class="text-sm text-slate-500 mt-1">Premiera Hotel Kuala Lumpur</p>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-300 text-emerald-700 px-3 py-2 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 px-3 py-2 rounded text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="login-password" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-[#14b8a6]">
                    <button type="button" onclick="togglePassword('login-password', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">
                        👁
                    </button>
                </div>
            </div>
            <button type="submit"
                    class="w-full bg-[#14b8a6] hover:bg-[#0d9488] text-white font-medium py-2.5 rounded-lg transition">
                Login
            </button>
            <div class="flex justify-between text-sm">
                <a href="{{ route('forgot-password') }}" class="text-[#14b8a6] hover:underline">Forgot password?</a>
                <a href="{{ route('register') }}" class="text-slate-500 hover:underline">New user? Sign up</a>
            </div>
        </form>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁';
            }
        }
    </script>
</body>
</html>
