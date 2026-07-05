<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Sign Up - EventEase</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center py-8">
    <div class="w-full max-w-md bg-white rounded-xl shadow-md border border-slate-200 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-[#1e3a5f]">Create Customer Account</h1>
            <p class="text-sm text-slate-500 mt-1">View events associated with your email address</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 px-3 py-2 rounded text-sm">
                <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Username *</label>
                    <input type="text" name="username" value="{{ old('username') }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <p class="text-xs text-slate-400 mt-1">Use the email given to our Sales team to see existing events.</p>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Password * <span class="text-slate-400">(minimum 8 characters)</span></label>
                <input type="password" name="password" required minlength="8" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Confirm Password *</label>
                <input type="password" name="password_confirmation" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2 text-xs text-emerald-700">
                This creates an active Customer account. Staff accounts can only be created by an Administrator.
            </div>
            <button type="submit" class="w-full bg-[#14b8a6] hover:bg-[#0d9488] text-white font-medium py-2.5 rounded-lg">Create Account</button>
            <div class="text-center"><a href="{{ route('login') }}" class="text-sm text-slate-500 hover:underline">Already have an account? Login</a></div>
        </form>
    </div>
</body>
</html>
