{{-- Sidebar Header / Logo --}}
<div class="flex items-center gap-3 px-4 py-5 border-b border-slate-800">
    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-bold text-sm shadow-lg shadow-emerald-500/20">
        M
    </div>
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity duration-200" x-transition:leave="transition-opacity duration-100">
        <p class="font-bold text-white text-sm leading-none">MATEPALA</p>
        <p class="text-xs text-slate-400 mt-0.5">Admin Panel</p>
    </div>
</div>

{{-- Navigation --}}
<nav class="flex-1 overflow-y-auto py-4 px-2 space-y-1">

    {{-- Dashboard --}}
    <a href="{{ route('admin.dashboard') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span x-show="sidebarOpen">Dashboard</span>
    </a>

    {{-- Section Label: Konten --}}
    <div x-show="sidebarOpen" class="px-3 pt-4 pb-1">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Konten</p>
    </div>

    {{-- Posts --}}
    <a href="{{ route('admin.posts.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <span x-show="sidebarOpen">Blog & Berita</span>
    </a>

    {{-- Activities --}}
    <a href="{{ route('admin.activities.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span x-show="sidebarOpen">Kegiatan</span>
    </a>

    {{-- Gallery --}}
    <a href="{{ route('admin.gallery.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span x-show="sidebarOpen">Galeri Foto</span>
    </a>

    {{-- Section Label: Organisasi --}}
    <div x-show="sidebarOpen" class="px-3 pt-4 pb-1">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Organisasi</p>
    </div>

    {{-- Members --}}
    <a href="{{ route('admin.members.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span x-show="sidebarOpen">Anggota</span>
    </a>

    {{-- Divisions --}}
    <a href="{{ route('admin.divisions.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.divisions.*') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
        </svg>
        <span x-show="sidebarOpen">Divisi</span>
    </a>

    {{-- Section Label: Fitur Khusus --}}
    <div x-show="sidebarOpen" class="px-3 pt-4 pb-1">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Fitur Khusus</p>
    </div>

    {{-- Recruitment --}}
    <a href="{{ route('admin.recruitment.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.recruitment.index') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
        </svg>
        <span x-show="sidebarOpen">Overview Rekrutmen</span>
    </a>

    {{-- Recruitment Periods --}}
    <a href="{{ route('admin.recruitment.periods') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.recruitment.periods') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span x-show="sidebarOpen">Kelola Periode</span>
    </a>

    {{-- Inventory --}}
    <a href="{{ route('admin.inventory.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <span x-show="sidebarOpen">Inventaris Alat</span>
    </a>

    {{-- Finances / Cash Flow --}}
    <a href="{{ route('admin.finances.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.finances.*') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <span x-show="sidebarOpen">Uang Kas</span>
    </a>

    {{-- Settings --}}
    <div x-show="sidebarOpen" class="px-3 pt-4 pb-1">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Sistem</p>
    </div>

    <a href="{{ route('admin.settings.index') }}"
       class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <svg class="sidebar-icon w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span x-show="sidebarOpen">Pengaturan</span>
    </a>
</nav>

{{-- User Footer --}}
<div class="border-t border-slate-800 p-3">
    <div class="flex items-center gap-3">
        <div class="h-9 w-9 shrink-0 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-xs font-bold text-white">
            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
        </div>
        <div x-show="sidebarOpen" class="flex-1 min-w-0">
            <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
            <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email ?? '' }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}" x-show="sidebarOpen">
            @csrf
            <button type="submit" title="Logout" class="text-slate-400 hover:text-red-400 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>
    </div>
</div>
