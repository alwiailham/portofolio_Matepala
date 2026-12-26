@extends('frontend.layouts.app')

@section('content')

{{-- Hero Section --}}
<section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden">
    {{-- Background Image with Overlay --}}
    <div class="absolute inset-0 z-0">
        {{-- For a real application, we would use a hero image from the settings or a default one --}}
        <div class="absolute inset-0 bg-slate-950/80 z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent z-10"></div>
        
        {{-- Placeholder pattern since we don't have a specific image yet --}}
        <div class="w-full h-full bg-[url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-30 mix-blend-luminosity"></div>
    </div>

    {{-- Decorative elements --}}
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-emerald-500/20 rounded-full blur-[100px] pointer-events-none z-0"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-teal-500/20 rounded-full blur-[100px] pointer-events-none z-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-medium mb-8 animate-[fade-in-up_1s_ease-out]">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            Organisasi Pecinta Alam
        </div>
        
        <h1 class="font-heading text-5xl md:text-7xl font-extrabold text-white tracking-tight mb-6 animate-[fade-in-up_1s_ease-out_0.2s_both]">
            {{ $profiles['org_name']->value ?? 'MATEPALA' }}
        </h1>
        
        <p class="text-xl md:text-2xl text-slate-300 max-w-3xl mx-auto mb-10 font-light animate-[fade-in-up_1s_ease-out_0.4s_both]">
            {{ $profiles['org_tagline']->value ?? 'Jelajahi Alam, Lestarikan Kehidupan, Ciptakan Petualangan.' }}
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-[fade-in-up_1s_ease-out_0.6s_both]">
            <a href="{{ route('about') }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-white text-slate-900 font-bold hover:bg-slate-200 transition-colors shadow-[0_0_30px_rgba(255,255,255,0.2)] hover:shadow-[0_0_40px_rgba(255,255,255,0.4)]">
                Kenali Kami
            </a>
            @if($activeRecruitment)
                <a href="{{ route('recruitment.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-emerald-500 text-white font-bold hover:bg-emerald-400 transition-colors shadow-[0_0_30px_rgba(16,185,129,0.3)] hover:shadow-[0_0_40px_rgba(16,185,129,0.5)]">
                    Daftar Anggota Baru
                </a>
            @else
                <a href="{{ route('activities.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-slate-800 text-white font-bold hover:bg-slate-700 transition-colors border border-slate-700">
                    Lihat Kegiatan
                </a>
            @endif
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce z-10 hidden md:block">
        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

{{-- About Snippet Section --}}
<section class="py-24 relative z-10 border-t border-slate-900 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1 relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-emerald-500/20 to-teal-500/20 rounded-3xl blur-2xl z-0"></div>
                <div class="relative z-10 grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="rounded-2xl overflow-hidden aspect-[4/5] border border-slate-800 bg-slate-900 transform translate-y-8">
                            <img src="https://images.unsplash.com/photo-1522163182402-834f871fd851?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover opacity-80 hover:opacity-100 transition-opacity duration-500" alt="Activity">
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="rounded-2xl overflow-hidden aspect-[4/5] border border-slate-800 bg-slate-900">
                            <img src="https://images.unsplash.com/photo-1551632811-561732d1e306?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover opacity-80 hover:opacity-100 transition-opacity duration-500" alt="Hiking">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="order-1 lg:order-2">
                <h2 class="font-heading text-sm font-bold text-emerald-400 uppercase tracking-widest mb-3">Tentang MATEPALA</h2>
                <h3 class="font-heading text-3xl md:text-4xl font-bold text-white mb-6 leading-tight">
                    Lebih Dari Sekadar <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-400">Pencinta Alam</span>
                </h3>
                <p class="text-slate-400 text-lg leading-relaxed mb-8">
                    {{ $profiles['org_description']->value ?? 'MATEPALA adalah organisasi mahasiswa pencinta alam yang berfokus pada kegiatan alam bebas, pelestarian lingkungan, dan pengembangan karakter anggota melalui petualangan edukatif.' }}
                </p>
                
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="border-l-2 border-emerald-500 pl-4">
                        <p class="text-3xl font-heading font-bold text-white mb-1">{{ \App\Models\Member::count() }}+</p>
                        <p class="text-sm text-slate-500 font-medium uppercase tracking-wider">Anggota Aktif</p>
                    </div>
                    <div class="border-l-2 border-teal-500 pl-4">
                        <p class="text-3xl font-heading font-bold text-white mb-1">{{ \App\Models\Activity::count() }}+</p>
                        <p class="text-sm text-slate-500 font-medium uppercase tracking-wider">Kegiatan</p>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-emerald-400 font-bold hover:text-emerald-300 transition-colors group">
                    Lebih Lanjut Tentang Kami
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Divisions Section --}}
<section class="py-24 relative bg-slate-900 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="font-heading text-sm font-bold text-emerald-400 uppercase tracking-widest mb-3">Bidang & Divisi</h2>
            <h3 class="font-heading text-3xl md:text-4xl font-bold text-white mb-6">Jelajahi Minatmu Bersama Kami</h3>
            <p class="text-slate-400">MATEPALA memiliki berbagai divisi spesialisasi untuk mewadahi minat dan bakat anggota di alam bebas.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($divisions as $division)
            <div class="group relative rounded-3xl border border-slate-800 bg-slate-950 overflow-hidden hover:border-emerald-500/50 transition-all duration-300 hover:-translate-y-1">
                <div class="aspect-[4/3] w-full overflow-hidden relative">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent z-10"></div>
                    @if($division->cover_image)
                        <img src="{{ asset('storage/' . $division->cover_image) }}" alt="{{ $division->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full bg-slate-800 flex items-center justify-center">
                            <svg class="w-16 h-16 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    @endif
                    <div class="absolute bottom-6 left-6 right-6 z-20">
                        <h4 class="font-heading text-2xl font-bold text-white mb-2">{{ $division->name }}</h4>
                    </div>
                </div>
                <div class="p-6 pt-0">
                    <p class="text-slate-400 text-sm line-clamp-3 mb-6">{{ $division->description }}</p>
                    <a href="{{ route('divisions.show', $division->slug) }}" class="text-sm font-bold text-white group-hover:text-emerald-400 transition-colors flex items-center gap-2">
                        Pelajari <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-slate-500 py-10">
                Data divisi belum tersedia.
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Upcoming/Featured Activities Section --}}
<section class="py-24 relative border-t border-slate-900 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <h2 class="font-heading text-sm font-bold text-emerald-400 uppercase tracking-widest mb-3">Agenda Terdekat</h2>
                <h3 class="font-heading text-3xl md:text-4xl font-bold text-white">Kegiatan Mendatang</h3>
            </div>
            <a href="{{ route('activities.index') }}" class="shrink-0 px-6 py-3 rounded-full border border-slate-700 text-white font-semibold hover:bg-slate-800 transition-colors">
                Lihat Semua Jadwal
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @forelse($featuredActivities as $activity)
            <a href="{{ route('activities.show', $activity) }}" class="group block rounded-3xl border border-slate-800 bg-slate-900 p-3 hover:border-emerald-500/30 hover:bg-slate-800/50 transition-all duration-300">
                <div class="relative aspect-video rounded-2xl overflow-hidden mb-5">
                    @if($activity->thumbnail)
                        <img src="{{ asset('storage/' . $activity->thumbnail) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-slate-800 flex items-center justify-center text-slate-600">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 text-xs font-bold rounded-full backdrop-blur-md bg-black/50 text-white border border-white/10 shadow-lg">
                            {{ $activity->date_range_label }}
                        </span>
                    </div>
                </div>
                <div class="px-3 pb-3">
                    <div class="flex items-center gap-2 mb-3">
                        @if($activity->division)
                            <span class="text-xs font-medium text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-md">{{ $activity->division->name }}</span>
                        @endif
                        <span class="text-xs text-slate-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ Str::limit($activity->location, 20) }}
                        </span>
                        @if($activity->participant_count)
                            <span class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $activity->participant_count }} Orang
                            </span>
                        @endif
                    </div>
                    <h4 class="font-heading text-xl font-bold text-white mb-2 group-hover:text-emerald-400 transition-colors">{{ $activity->title }}</h4>
                    <p class="text-slate-400 text-sm line-clamp-2">{{ $activity->description }}</p>
                </div>
            </a>
            @empty
            <div class="col-span-full py-12 rounded-3xl border border-dashed border-slate-800 text-center">
                <p class="text-slate-500">Belum ada agenda kegiatan terdekat.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Latest News Section --}}
<section class="py-24 relative bg-slate-900 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="font-heading text-sm font-bold text-emerald-400 uppercase tracking-widest mb-3">Blog & Artikel</h2>
            <h3 class="font-heading text-3xl md:text-4xl font-bold text-white mb-6">Kabar Terbaru MATEPALA</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($recentPosts as $post)
            <article class="group">
                <a href="{{ route('posts.show', $post) }}" class="block mb-5 overflow-hidden rounded-2xl aspect-[16/10] bg-slate-800 relative">
                    @if($post->featured_image)
                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                    <div class="absolute inset-0 ring-1 ring-inset ring-white/10 rounded-2xl"></div>
                </a>
                <div class="flex items-center gap-3 text-xs font-medium text-slate-400 mb-3">
                    @if($post->category)
                        <span class="text-emerald-400">{{ $post->category->name }}</span>
                        <span>&bull;</span>
                    @endif
                    <time datetime="{{ $post->published_at }}">{{ $post->published_at->format('d M Y') }}</time>
                </div>
                <h4 class="font-heading text-xl font-bold text-white mb-3 group-hover:text-emerald-400 transition-colors line-clamp-2">
                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                </h4>
                <p class="text-slate-400 text-sm line-clamp-3 mb-4">
                    {{ $post->excerpt }}
                </p>
                <a href="{{ route('posts.show', $post) }}" class="text-sm font-bold text-white hover:text-emerald-400 transition-colors inline-flex items-center gap-1">
                    Baca Selengkapnya <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </article>
            @empty
            <div class="col-span-full text-center text-slate-500 py-10">
                Belum ada berita yang dipublikasikan.
            </div>
            @endforelse
        </div>
        
        <div class="mt-12 text-center">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-colors font-medium">
                Lihat Semua Artikel
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- CTA Section --}}
@if($activeRecruitment)
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-emerald-600 z-0"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1504280390267-331047c66d25?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay opacity-30 z-0"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-emerald-900/90 to-emerald-600/80 z-0"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h2 class="font-heading text-3xl md:text-5xl font-bold text-white mb-6">Pendidikan Dasar Angkatan Baru</h2>
        <p class="text-emerald-100 text-lg md:text-xl mb-10 max-w-2xl mx-auto">
            Mari bergabung bersama MATEPALA. Jadikan alam sebagai guru terbaikmu dan temukan pengalaman tak terlupakan bersama keluarga baru.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('recruitment.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-white text-emerald-700 font-bold hover:bg-slate-100 transition-colors shadow-xl">
                Daftar Sekarang
            </a>
            <a href="{{ route('about') }}" class="w-full sm:w-auto px-8 py-4 rounded-full border border-white/30 text-white font-bold hover:bg-white/10 transition-colors">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</section>
@endif

@endsection
