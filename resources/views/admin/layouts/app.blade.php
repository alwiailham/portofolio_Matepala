<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — MATEPALA Admin</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Custom Admin Styles --}}
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link {
            transition: all 0.2s ease;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background-color: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border-right: 3px solid #10b981;
        }
        .sidebar-link.active .sidebar-icon {
            color: #10b981;
        }
        .stat-card {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border: 1px solid rgba(255,255,255,0.05);
        }
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="h-full bg-slate-950 text-slate-100" x-data="{ sidebarOpen: true, mobileOpen: false }">

    {{-- Mobile Overlay --}}
    <div x-cloak x-show="mobileOpen"
         @click="mobileOpen = false"
         class="fixed inset-0 z-20 bg-black/60 lg:hidden"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    <div class="flex h-full">
        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'w-64' : 'w-20'"
            class="hidden lg:flex flex-col fixed inset-y-0 z-30 bg-slate-900 border-r border-slate-800 transition-all duration-300 overflow-hidden"
        >
            @include('admin.partials.sidebar')
        </aside>

        {{-- Mobile Sidebar --}}
        <aside
            x-cloak
            x-show="mobileOpen"
            class="flex flex-col fixed inset-y-0 z-30 w-64 bg-slate-900 border-r border-slate-800 lg:hidden"
            x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
        >
            @include('admin.partials.sidebar')
        </aside>

        {{-- Main Content --}}
        <div
            :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-20'"
            class="flex-1 flex flex-col min-h-screen transition-all duration-300"
        >
            {{-- Topbar --}}
            @include('admin.partials.topbar')

            {{-- Page Content --}}
            <main class="flex-1 p-6">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                         class="mb-6 flex items-center gap-3 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-400">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-400">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Page Header --}}
                @hasSection('page-header')
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-white">@yield('page-title')</h1>
                            @hasSection('page-subtitle')
                                <p class="text-sm text-slate-400 mt-1">@yield('page-subtitle')</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-3">
                            @yield('page-actions')
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="border-t border-slate-800 px-6 py-4 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} MATEPALA Admin Panel. Dibuat dengan ❤️
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
