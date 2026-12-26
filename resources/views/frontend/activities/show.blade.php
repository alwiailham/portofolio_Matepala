@extends('frontend.layouts.app')

@section('title', $activity->title . ' - MATEPALA')
@section('meta_description', Str::limit(strip_tags($activity->description), 160))
@if($activity->thumbnail)
    @section('meta_image', asset('storage/' . $activity->thumbnail))
@endif

@section('content')

{{-- Activity Hero --}}
<section class="relative pt-24 pb-16 lg:pt-32 lg:pb-24 border-b border-slate-800 overflow-hidden">
    {{-- Background --}}
    <div class="absolute inset-0 z-0">
        @if($activity->thumbnail)
            <img src="{{ asset('storage/' . $activity->thumbnail) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover mix-blend-luminosity opacity-20">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/90 to-slate-900/50 z-10"></div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-8">
            <div class="flex-1">
                @if($activity->division)
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-bold mb-4 border border-emerald-500/20">
                        {{ $activity->division->name }}
                    </div>
                @endif
                <h1 class="font-heading text-3xl md:text-5xl font-bold text-white mb-4 leading-tight">{{ $activity->title }}</h1>
                <p class="text-xl text-slate-300 font-light max-w-3xl line-clamp-2">{{ $activity->description }}</p>
            </div>
            
            <div class="shrink-0 bg-slate-900/80 backdrop-blur-md border border-slate-700 rounded-3xl p-6 shadow-2xl text-center w-full md:w-auto">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Pelaksanaan</p>
                <div class="text-4xl font-heading font-black text-white mb-1">{{ $activity->activity_date->format('d') }}</div>
                <div class="text-emerald-400 font-bold uppercase tracking-wider">{{ $activity->activity_date->format('M Y') }}</div>
            </div>
        </div>
    </div>
</section>

{{-- Content --}}
<section class="py-12 lg:py-20 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            {{-- Main Column --}}
            <div class="lg:col-span-2">
                @if($activity->thumbnail)
                    <div class="rounded-3xl overflow-hidden mb-12 border border-slate-800 shadow-2xl">
                        <img src="{{ asset('storage/' . $activity->thumbnail) }}" alt="{{ $activity->title }}" class="w-full h-auto aspect-video object-cover">
                    </div>
                @endif

                <h2 class="font-heading text-2xl font-bold text-white mb-6">Detail Kegiatan</h2>
                <div class="prose prose-invert prose-emerald lg:prose-lg max-w-none text-slate-300 mb-12">
                    {!! nl2br(e($activity->description)) !!}
                </div>

                {{-- Image Gallery if any --}}
                @if($activity->galleries && $activity->galleries->count() > 0)
                    <h3 class="font-heading text-xl font-bold text-white mb-6 border-t border-slate-800 pt-10">Galeri Foto</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($activity->galleries as $photo)
                            <a href="{{ asset('storage/' . $photo->file_path) }}" target="_blank" class="block rounded-xl overflow-hidden border border-slate-800 aspect-square group">
                                <img src="{{ asset('storage/' . $photo->file_path) }}" alt="{{ $photo->title ?? $activity->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1 space-y-8">
                
                {{-- Info Card --}}
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sticky top-24">
                    <h3 class="font-heading font-bold text-white mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Informasi Utama
                    </h3>
                    
                    <ul class="space-y-6">
                        <li class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center shrink-0 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal</p>
                                <p class="text-sm text-white font-medium">{{ $activity->activity_date->format('d F Y') }}</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center shrink-0 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Waktu</p>
                                <p class="text-sm text-white font-medium">{{ $activity->start_time ? substr($activity->start_time, 0, 5) : '-' }} s.d. {{ $activity->end_time ? substr($activity->end_time, 0, 5) : 'Selesai' }}</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center shrink-0 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Lokasi</p>
                                <p class="text-sm text-white font-medium">{{ $activity->location }}</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center shrink-0 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Status</p>
                                @if($activity->status == 'upcoming')
                                    <span class="inline-block px-2 py-1 rounded bg-blue-500/20 text-blue-400 text-xs font-bold border border-blue-500/30">Akan Datang</span>
                                @elseif($activity->status == 'ongoing')
                                    <span class="inline-block px-2 py-1 rounded bg-emerald-500/20 text-emerald-400 text-xs font-bold border border-emerald-500/30">Berlangsung</span>
                                @else
                                    <span class="inline-block px-2 py-1 rounded bg-slate-800 text-slate-400 text-xs font-bold border border-slate-700">Selesai</span>
                                @endif
                            </div>
                        </li>
                    </ul>

                    <div class="mt-8 pt-6 border-t border-slate-800">
                        <a href="https://wa.me/?text={{ urlencode('Info Kegiatan MATEPALA: ' . $activity->title . ' - ' . request()->fullUrl()) }}" target="_blank" class="w-full flex items-center justify-center gap-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white font-bold py-3 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.005-5.074 4.138-9.206 9.214-9.206 5.083 0 9.213 4.134 9.213 9.206 0 5.074-4.136 9.206-9.213 9.206.002-.001.002-.001-.002-.001z"/></svg>
                            Tanya Tentang Kegiatan
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
