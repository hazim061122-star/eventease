<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventEase') - Premiera Hotel KL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 min-h-screen">

    <!-- Top Navy Header -->
    <header class="bg-[#1e3a5f] text-white">
        <div class="flex items-center justify-between px-6 py-3">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-tight">EventEase</a>
            <div class="flex items-center gap-4">

                <!-- Notification Bell -->
                <a href="{{ route('notifications.index') }}" class="relative text-slate-200 hover:text-white">
                    🔔
                    @php
                        $unread = auth()->check()
                            ? \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count()
                            : 0;
                        $pendingSignups = (auth()->check() && auth()->user()->role === 'Admin')
                            ? \App\Models\User::where('is_active', false)->count()
                            : 0;
                    @endphp
                    @if($unread > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center">{{ $unread }}</span>
                    @endif
                </a>

                <!-- User Menu -->
                <div class="relative" id="user-menu-wrapper">
                    <button onclick="toggleUserMenu()"
                            class="text-sm font-medium flex items-center gap-1.5 focus:outline-none">
                        <span class="bg-[#14b8a6] text-white text-xs font-bold w-7 h-7 rounded-full flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                        </span>
                        {{ auth()->user()->full_name }}
                        @if($pendingSignups > 0)
                            <span class="bg-red-500 text-white text-[10px] rounded-full px-1.5 py-0.5 font-bold">{{ $pendingSignups }}</span>
                        @endif
                        <span class="text-xs opacity-60" id="menu-arrow">▾</span>
                    </button>

                    <!-- Dropdown -->
                    <div id="user-dropdown"
                         class="hidden absolute right-0 mt-2 w-52 bg-white text-slate-700 rounded-lg shadow-xl border border-slate-100 py-1 z-50">
                        <div class="px-4 py-2 border-b border-slate-100">
                            <p class="text-xs font-semibold text-slate-800">{{ auth()->user()->full_name }}</p>
                            @php $dept = auth()->user()->department; @endphp
                            <p class="text-xs text-slate-400">{{ auth()->user()->role }}{{ $dept ? ' · ' . $dept : '' }}</p>
                        </div>
                        <a href="{{ route('change-password') }}"
                           class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-slate-50 transition">
                            🔑 <span>Change Password</span>
                        </a>
                        @if(auth()->user()->role === 'Admin' && $pendingSignups > 0)
                            <a href="{{ route('users.index', ['status' => 'inactive']) }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-slate-50 text-amber-600 transition">
                                👤 <span>Pending Signups ({{ $pendingSignups }})</span>
                            </a>
                        @endif
                        <div class="border-t border-slate-100 mt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm hover:bg-red-50 text-red-600 transition">
                                    🚪 <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Tab Navigation -->
        <nav class="flex gap-1 px-6 border-t border-white/10 overflow-x-auto">
            @php
                $role = auth()->user()->role;
                $tabs = [
                    ['label' => 'Dashboard',  'route' => 'dashboard',           'roles' => ['GM','Sales','Operations','Accounts','Admin','Customer']],
                    ['label' => $role === 'Customer' ? 'My Events' : 'Events', 'route' => 'events.index', 'roles' => ['GM','Sales','Admin','Customer']],
                    ['label' => $role === 'Customer' ? 'My Requests' : 'Change Requests', 'route' => 'change-requests.index', 'roles' => ['Customer','Sales','Admin']],
                    ['label' => 'BEO',        'route' => 'beo.index',            'roles' => ['GM','Sales','Admin']],
                    ['label' => 'My BEOs',    'route' => 'readiness.my-beos',    'roles' => ['Operations']],
                    ['label' => 'Calendar',   'route' => 'calendar.index',       'roles' => ['GM','Sales','Operations','Admin']],
                    ['label' => 'Readiness',  'route' => 'readiness.dashboard',  'roles' => ['Sales','GM','Admin']],
                    ['label' => 'Payments',   'route' => 'payments.index',       'roles' => ['Accounts','GM','Admin']],
                    ['label' => 'Reports',    'route' => 'reports.index',        'roles' => ['GM','Accounts','Admin']],
                    ['label' => 'Users',      'route' => 'users.index',          'roles' => ['Admin']],
                    ['label' => 'Audit Log',  'route' => 'audit.index',          'roles' => ['GM','Admin']],
                ];
            @endphp
            @foreach($tabs as $tab)
                @if(in_array($role, $tab['roles']))
                    <a href="{{ route($tab['route']) }}"
                       class="px-4 py-2.5 text-sm font-medium whitespace-nowrap transition
                           {{ request()->routeIs($tab['route'].'*') ? 'bg-[#14b8a6] text-white' : 'text-slate-200 hover:bg-white/10' }} rounded-t">
                        {{ $tab['label'] }}
                        @if($tab['route'] === 'users.index' && $pendingSignups > 0)
                            <span class="ml-1 bg-red-500 text-white text-[10px] rounded-full px-1.5 py-0.5">{{ $pendingSignups }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-6">
        @if(session('success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        function toggleUserMenu() {
            const dropdown = document.getElementById('user-dropdown');
            const arrow    = document.getElementById('menu-arrow');
            const hidden   = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden', !hidden);
            arrow.textContent = hidden ? '▴' : '▾';
        }

        document.addEventListener('click', function(e) {
            const wrapper  = document.getElementById('user-menu-wrapper');
            const dropdown = document.getElementById('user-dropdown');
            const arrow    = document.getElementById('menu-arrow');
            if (wrapper && !wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
                arrow.textContent = '▾';
            }
        });
    </script>

</body>
</html>
