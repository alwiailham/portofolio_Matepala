<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo 
        title="{{ View::getSection('title', 'MATEPALA - Mahasiswa Pencinta Alam') }}"
        description="{{ View::getSection('meta_description', 'MATEPALA adalah organisasi mahasiswa pencinta alam yang berfokus pada kegiatan alam bebas, pelestarian lingkungan, dan pengembangan karakter.') }}"
        image="{{ View::getSection('meta_image', null) }}"
    />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|outfit:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Outfit', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #10b981; }

        /* Noise Texture */
        .bg-noise {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.04'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-300 selection:bg-emerald-500/30 selection:text-emerald-200">
    <div class="fixed inset-0 z-[-1] bg-noise pointer-events-none"></div>

    {{-- Navigation --}}
    <nav x-data="{ scrolled: false, mobileMenuOpen: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="{ 'bg-slate-950/80 backdrop-blur-md border-b border-white/5 py-3 shadow-lg': scrolled, 'bg-transparent py-5': !scrolled }"
         class="fixed w-full top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    @php $logo = \App\Models\OrganizationProfile::where('key', 'org_logo')->first(); @endphp
                    @if($logo && $logo->value)
                        <img src="{{ asset('storage/' . $logo->value) }}" alt="Logo" class="h-10 w-10 object-contain drop-shadow-[0_0_8px_rgba(16,185,129,0.5)] group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center text-white font-bold text-lg shadow-[0_0_15px_rgba(16,185,129,0.5)] group-hover:scale-105 transition-transform duration-300">M</div>
                    @endif
                    <span class="font-heading font-bold text-xl tracking-tight text-white group-hover:text-emerald-400 transition-colors">
                        {{ \App\Models\OrganizationProfile::where('key', 'org_name')->value('value') ?? 'MATEPALA' }}
                    </span>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->routeIs('home') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->routeIs('about') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Tentang Kami</a>
                    <a href="{{ route('divisions.index') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->routeIs('divisions.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Divisi</a>
                    <a href="{{ route('posts.index') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->routeIs('posts.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Berita</a>
                    <a href="{{ route('activities.index') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->routeIs('activities.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Kegiatan</a>
                    <a href="{{ route('gallery.index') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->routeIs('gallery.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Galeri</a>
                    <a href="{{ route('finances.index') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->routeIs('finances.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Uang Kas</a>
                    
                    <a href="{{ route('recruitment.index') }}" class="ml-4 px-5 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-white text-sm font-semibold shadow-[0_0_20px_rgba(16,185,129,0.3)] hover:shadow-[0_0_25px_rgba(16,185,129,0.5)] transition-all duration-300 transform hover:-translate-y-0.5">
                        Gabung Kami
                    </a>
                </div>

                {{-- Mobile Menu Button --}}
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-300 hover:text-white p-2">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu Dropdown --}}
        <div x-show="mobileMenuOpen" x-collapse x-cloak class="md:hidden bg-slate-900 border-b border-slate-800 absolute w-full">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('home') ? 'bg-emerald-500/10 text-emerald-400 font-bold' : 'text-slate-300 hover:bg-slate-800' }}">Beranda</a>
                <a href="{{ route('about') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('about') ? 'bg-emerald-500/10 text-emerald-400 font-bold' : 'text-slate-300 hover:bg-slate-800' }}">Tentang Kami</a>
                <a href="{{ route('divisions.index') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('divisions.*') ? 'bg-emerald-500/10 text-emerald-400 font-bold' : 'text-slate-300 hover:bg-slate-800' }}">Divisi</a>
                <a href="{{ route('posts.index') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('posts.*') ? 'bg-emerald-500/10 text-emerald-400 font-bold' : 'text-slate-300 hover:bg-slate-800' }}">Berita</a>
                <a href="{{ route('activities.index') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('activities.*') ? 'bg-emerald-500/10 text-emerald-400 font-bold' : 'text-slate-300 hover:bg-slate-800' }}">Kegiatan</a>
                <a href="{{ route('gallery.index') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('gallery.*') ? 'bg-emerald-500/10 text-emerald-400 font-bold' : 'text-slate-300 hover:bg-slate-800' }}">Galeri</a>
                <a href="{{ route('finances.index') }}" class="block px-4 py-3 rounded-xl {{ request()->routeIs('finances.*') ? 'bg-emerald-500/10 text-emerald-400 font-bold' : 'text-slate-300 hover:bg-slate-800' }}">Transparansi Kas</a>
                <a href="{{ route('recruitment.index') }}" class="block mt-4 px-4 py-3 rounded-xl bg-emerald-500 text-white font-bold text-center">Gabung Kami</a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="min-h-screen pt-20">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-900 border-t border-slate-800 pt-16 pb-8 mt-20 relative overflow-hidden">
        {{-- Decorative glow --}}
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-emerald-500/5 blur-[120px] rounded-full pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                
                {{-- Brand Col --}}
                <div class="lg:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 mb-4">
                        @if($logo && $logo->value)
                            <img src="{{ asset('storage/' . $logo->value) }}" alt="Logo" class="h-8 w-8 object-contain">
                        @else
                            <div class="h-8 w-8 rounded-lg bg-emerald-500 flex items-center justify-center text-white font-bold text-sm">M</div>
                        @endif
                        <span class="font-heading font-bold text-xl tracking-tight text-white">
                            {{ \App\Models\OrganizationProfile::where('key', 'org_name')->value('value') ?? 'MATEPALA' }}
                        </span>
                    </a>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">
                        {{ \App\Models\OrganizationProfile::where('key', 'org_description')->value('value') ?? 'Mahasiswa Pencinta Alam. Organisasi penggiat alam bebas yang bergerak di bidang pelestarian lingkungan dan petualangan.' }}
                    </p>
                    <div class="flex items-center gap-3">
                        @foreach(\App\Models\Contact::where('is_active', true)->whereIn('type', ['instagram', 'youtube'])->get() as $social)
                            <a href="{{ $social->value }}" target="_blank" class="h-10 w-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-emerald-500 hover:text-white transition-all">
                                @if($social->type == 'instagram')
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                @else
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Links Col --}}
                <div>
                    <h4 class="text-white font-bold mb-4">Navigasi</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm">Tentang Kami</a></li>
                        <li><a href="{{ route('posts.index') }}" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm">Berita & Artikel</a></li>
                        <li><a href="{{ route('activities.index') }}" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm">Jadwal Kegiatan</a></li>
                    </ul>
                </div>

                {{-- Links Col 2 --}}
                <div>
                    <h4 class="text-white font-bold mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('inventory.index') }}" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm">Peminjaman Alat</a></li>
                        <li><a href="{{ route('recruitment.index') }}" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm">Pendaftaran Anggota</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm">Galeri Kegiatan</a></li>
                        <li><a href="{{ route('finances.index') }}" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm">Transparansi Uang Kas</a></li>
                    </ul>
                </div>

                {{-- Contact Col --}}
                <div>
                    <h4 class="text-white font-bold mb-4">Hubungi Kami</h4>
                    <ul class="space-y-3">
                        @foreach(\App\Models\Contact::where('is_active', true)->whereIn('type', ['address', 'email', 'phone'])->get() as $contact)
                            <li class="flex items-start gap-3 text-slate-400 text-sm">
                                <div class="mt-0.5 text-emerald-400">
                                    @if($contact->type == 'address')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    @elseif($contact->type == 'email')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    @endif
                                </div>
                                <span>{{ $contact->value }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-slate-500 text-sm">
                    &copy; {{ date('Y') }} {{ \App\Models\OrganizationProfile::where('key', 'org_name')->value('value') ?? 'MATEPALA' }}. All rights reserved.
                </p>
                <div class="flex items-center gap-4 text-sm text-slate-500">
                    <a href="{{ route('login') }}" class="hover:text-emerald-400 transition-colors">Admin Login</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
