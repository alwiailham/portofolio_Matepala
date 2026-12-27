@extends('frontend.layouts.app')

@section('title', 'Divisi MATEPALA')

@section('content')

{{-- Hero Section --}}
<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-slate-900/90 mix-blend-multiply z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/50 via-slate-900/80 to-slate-900 z-10"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-10"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-semibold tracking-wider mb-4 border border-emerald-500/20">
            STRUKTUR ORGANISASI
        </span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white font-heading mb-6 leading-tight">
            Divisi123 <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-500">MATEPALA</span>
        </h1>
        <p class="text-lg text-slate-300 max-w-2xl mx-auto mb-8">
            Kenali lebih dekat bidang-bidang keahlian yang ada di dalam organisasi kami. Saat ini terdapat <strong class="text-emerald-400">{{ $divisions->count() }} Divisi</strong> aktif.
        </p>
    </div>
</section>

{{-- Divisions Grid --}}
<section class="py-12 pb-24 relative z-20 -mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($divisions as $division)
                <div class="group bg-slate-800/50 backdrop-blur-sm rounded-3xl overflow-hidden border border-slate-700/50 hover:border-emerald-500/50 transition-all duration-300 hover:shadow-2xl hover:shadow-emerald-500/10 hover:-translate-y-2 flex flex-col">
                    <div class="relative h-60 overflow-hidden">
                        @if ($division->cover_image)
                            <img src="{{ asset('storage/' . $division->cover_image) }}" alt="{{ $division->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-slate-700 to-slate-800 flex items-center justify-center transition-transform duration-500 group-hover:scale-110">
                                <svg class="w-16 h-16 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent"></div>
                        <div class="absolute bottom-4 left-6 right-6">
                            <h3 class="text-2xl font-bold text-white font-heading">{{ $division->name }}</h3>
                        </div>
                    </div>
                    
                    <div class="p-6 flex-1 flex flex-col">
                        <p class="text-slate-400 text-sm mb-6 line-clamp-3">
                            {{ $division->description ?: 'Belum ada deskripsi untuk divisi ini.' }}
                        </p>
                        
                        <div class="flex items-center gap-4 mt-auto pt-4 border-t border-slate-700/50 mb-6">
                            <div class="flex flex-col">
                                <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Anggota</span>
                                <span class="text-white font-bold">{{ $division->members_count }}</span>
                            </div>
                            <div class="w-px h-8 bg-slate-700/50"></div>
                            <div class="flex flex-col">
                                <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Kegiatan</span>
                                <span class="text-white font-bold">{{ $division->activities_count }}</span>
                            </div>
                        </div>
                        
                        <a href="{{ route('divisions.show', $division->slug) }}" class="inline-flex items-center justify-center w-full px-4 py-3 bg-slate-700/50 hover:bg-emerald-500 text-white text-sm font-semibold rounded-xl transition-colors duration-300 group/btn">
                            Lihat Profil Divisi
                            <svg class="w-4 h-4 ml-2 transform transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-slate-500 bg-slate-800/30 rounded-3xl border border-slate-700/50">
                    <svg class="mx-auto w-16 h-16 text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <p class="text-lg">Belum ada divisi yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
