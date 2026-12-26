@extends('frontend.layouts.app')

@section('title', 'Divisi ' . $division->name . ' - MATEPALA')

@section('content')

{{-- Hero Section --}}
<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
    <div class="absolute inset-0 z-0">
        @if ($division->cover_image)
            <img src="{{ asset('storage/' . $division->cover_image) }}" alt="{{ $division->name }}" class="w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-slate-900/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/80 to-transparent"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 text-center">
        <a href="{{ route('divisions.index') }}" class="inline-flex items-center text-slate-400 hover:text-emerald-400 text-sm font-medium mb-6 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Struktur Organisasi
        </a>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white font-heading mb-6 leading-tight">
            Divisi <span class="text-emerald-400">{{ $division->name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-6 text-sm font-medium text-slate-300">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                {{ $division->members->count() }} Anggota
            </span>
            <span class="w-1.5 h-1.5 rounded-full bg-slate-600"></span>
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $activities->total() }} Kegiatan
            </span>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 -mt-10 relative z-20">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-12">
            
            {{-- Visi Misi & Deskripsi --}}
            <div class="bg-slate-800/50 backdrop-blur-sm rounded-3xl p-8 lg:p-10 border border-slate-700/50">
                @if($division->description)
                    <div class="mb-10">
                        <h2 class="text-xl font-bold text-white font-heading mb-4 flex items-center gap-3">
                            <span class="w-8 h-1 bg-emerald-500 rounded-full"></span>
                            Tentang Divisi
                        </h2>
                        <div class="prose prose-invert prose-emerald max-w-none text-slate-300 leading-relaxed">
                            {!! nl2br(e($division->description)) !!}
                        </div>
                    </div>
                @endif
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @if($division->vision)
                        <div>
                            <h3 class="text-lg font-bold text-emerald-400 font-heading mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Visi
                            </h3>
                            <p class="text-slate-300 text-sm leading-relaxed">{!! nl2br(e($division->vision)) !!}</p>
                        </div>
                    @endif
                    
                    @if($division->mission)
                        <div>
                            <h3 class="text-lg font-bold text-emerald-400 font-heading mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Misi
                            </h3>
                            <div class="prose prose-invert prose-sm prose-emerald text-slate-300 leading-relaxed">
                                {!! nl2br(e($division->mission)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Kegiatan Divisi --}}
            <div>
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-white font-heading">Kegiatan Terbaru</h2>
                        <p class="text-slate-400 mt-1">Agenda dan aktivitas yang diselenggarakan oleh Divisi {{ $division->name }}.</p>
                    </div>
                </div>

                @if($activities->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($activities as $activity)
                            <a href="{{ route('activities.show', $activity->slug) }}" class="group bg-slate-800/40 rounded-2xl overflow-hidden border border-slate-700/50 hover:border-emerald-500/50 transition-all duration-300 flex flex-col">
                                <div class="relative h-48 overflow-hidden">
                                    @if($activity->thumbnail)
                                        <img src="{{ asset('storage/' . $activity->thumbnail) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    @else
                                        <div class="w-full h-full bg-slate-700 flex items-center justify-center transition-transform duration-500 group-hover:scale-110">
                                            <svg class="w-12 h-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent opacity-80"></div>
                                    <div class="absolute bottom-4 left-4 right-4">
                                        <span @class([
                                            'inline-block px-2.5 py-1 rounded-full text-xs font-semibold mb-2',
                                            'bg-blue-500/20 text-blue-300' => $activity->status === 'upcoming',
                                            'bg-amber-500/20 text-amber-300' => $activity->status === 'ongoing',
                                            'bg-emerald-500/20 text-emerald-300' => $activity->status === 'completed',
                                        ])>
                                            {{ match($activity->status) { 'upcoming' => 'Akan Datang', 'ongoing' => 'Sedang Berjalan', 'completed' => 'Selesai', default => 'Dibatalkan' } }}
                                        </span>
                                        <h3 class="text-lg font-bold text-white group-hover:text-emerald-400 transition-colors line-clamp-1">{{ $activity->title }}</h3>
                                    </div>
                                </div>
                                <div class="p-5 flex-1 flex flex-col">
                                    <p class="text-sm text-slate-400 line-clamp-2 mb-4">{{ Str::limit(strip_tags($activity->content), 100) }}</p>
                                    <div class="mt-auto flex items-center text-xs text-slate-500 gap-4">
                                        <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>{{ $activity->activity_date->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    
                    @if($activities->hasPages())
                        <div class="mt-8">
                            {{ $activities->links() }}
                        </div>
                    @endif
                @else
                    <div class="py-12 text-center bg-slate-800/30 rounded-2xl border border-slate-700/50">
                        <p class="text-slate-500">Belum ada kegiatan yang dipublikasikan.</p>
                    </div>
                @endif
            </div>
            
            {{-- Galeri Foto --}}
            @if($galleries->count() > 0)
            <div>
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-white font-heading">Galeri Divisi</h2>
                        <p class="text-slate-400 mt-1">Dokumentasi momen-momen penting divisi.</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($galleries as $gallery)
                        <div class="group relative rounded-xl overflow-hidden bg-slate-800 aspect-square cursor-pointer" x-data @click="$dispatch('open-lightbox', { src: '{{ asset('storage/' . $gallery->file_path) }}', title: '{{ addslashes($gallery->title ?? '') }}' })">
                            <img src="{{ asset('storage/' . $gallery->file_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        {{-- Sidebar --}}
        <div class="space-y-8">
            
            {{-- Pengurus Card --}}
            <div class="bg-slate-800/50 backdrop-blur-sm rounded-3xl p-6 border border-slate-700/50">
                <h3 class="text-lg font-bold text-white font-heading mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Anggota Divisi
                </h3>
                
                @if($division->members->count() > 0)
                    <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($division->members as $member)
                            <div class="flex items-center gap-4 bg-slate-900/50 p-3 rounded-xl border border-slate-700/50 hover:border-emerald-500/30 transition-colors">
                                <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-800 shrink-0 border border-slate-700">
                                    @if($member->photo)
                                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-500 font-bold text-lg">
                                            {{ substr($member->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-white truncate">{{ $member->name }}</p>
                                    <p class="text-xs text-slate-400 truncate">{{ $member->position }}</p>
                                    <p class="text-[10px] text-emerald-400 mt-0.5">{{ $member->period->name ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6">
                        <p class="text-slate-500 text-sm">Belum ada anggota terdaftar.</p>
                    </div>
                @endif
            </div>

            {{-- CTA Rekrutmen --}}
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-8 relative overflow-hidden shadow-xl shadow-emerald-500/20 text-center">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
                <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-slate-900 opacity-20 rounded-full blur-xl"></div>
                
                <h3 class="text-xl font-bold text-white mb-2 relative z-10">Tertarik Bergabung?</h3>
                <p class="text-emerald-50 text-sm mb-6 relative z-10">Jadilah bagian dari MATEPALA dan kembangkan potensi dirimu bersama Divisi {{ $division->name }}.</p>
                <a href="{{ route('recruitment.index') }}" class="inline-block w-full py-3 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition-colors shadow-lg relative z-10">
                    Daftar Sekarang
                </a>
            </div>
            
        </div>
    </div>
</div>

{{-- Lightbox Component --}}
<div x-data="{ 
        open: false, 
        src: '', 
        title: '',
        show(e) {
            this.src = e.detail.src;
            this.title = e.detail.title;
            this.open = true;
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.open = false;
            setTimeout(() => {
                this.src = '';
                this.title = '';
                document.body.style.overflow = 'auto';
            }, 300);
        }
    }" 
    @open-lightbox.window="show($event)"
    @keydown.escape.window="close()"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
    x-show="open"
    x-cloak>
    
    <div x-show="open" 
         x-transition.opacity.duration.300ms 
         @click="close()"
         class="fixed inset-0 bg-slate-900/95 backdrop-blur-sm cursor-zoom-out"></div>
         
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="relative max-w-5xl w-full max-h-[90vh] flex flex-col items-center">
         
        <button @click="close()" class="absolute -top-12 right-0 text-white/70 hover:text-white transition-colors p-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        
        <img :src="src" :alt="title" class="max-h-[85vh] w-auto object-contain rounded-lg shadow-2xl">
        
        <template x-if="title">
            <p x-text="title" class="text-white text-center mt-4 font-medium text-lg"></p>
        </template>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(30, 41, 59, 0.5);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(16, 185, 129, 0.5);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(16, 185, 129, 0.8);
}
</style>

@endsection
