@extends('frontend.layouts.app')

@section('title', 'Jadwal & Agenda Kegiatan MATEPALA')

@section('content')

{{-- Header --}}
<section class="pt-24 pb-12 lg:pt-32 lg:pb-16 bg-slate-900 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-6">Agenda Kegiatan</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Pantau jadwal, ekspedisi, pelatihan, dan kegiatan pengabdian masyarakat yang diadakan oleh MATEPALA.
        </p>
    </div>
</section>

{{-- Content --}}
<section class="py-12 bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Filters & Search --}}
        <div class="mb-10 flex flex-col md:flex-row gap-4 items-center justify-between bg-slate-900 border border-slate-800 p-4 rounded-2xl">
            <div class="flex items-center gap-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0 scrollbar-hide">
                <a href="{{ route('activities.index') }}" class="shrink-0 px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ !request('status') ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                    Semua Kegiatan
                </a>
                <a href="{{ route('activities.index', ['status' => 'upcoming']) }}" class="shrink-0 px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ request('status') === 'upcoming' ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                    Akan Datang
                </a>
                <a href="{{ route('activities.index', ['status' => 'ongoing']) }}" class="shrink-0 px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ request('status') === 'ongoing' ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                    Sedang Berlangsung
                </a>
                <a href="{{ route('activities.index', ['status' => 'completed']) }}" class="shrink-0 px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ request('status') === 'completed' ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                    Selesai
                </a>
            </div>

            <form action="{{ route('activities.index') }}" method="GET" class="w-full md:w-72 relative shrink-0">
                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan..." 
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 pl-10 pr-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </form>
        </div>

        {{-- Activities Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @forelse($activities as $activity)
                <a href="{{ route('activities.show', $activity) }}" class="group flex flex-col bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden hover:border-emerald-500/50 transition-all duration-300 relative">
                    
                    {{-- Status Badge --}}
                    <div class="absolute top-4 left-4 z-20">
                        @if($activity->status == 'upcoming')
                            <span class="px-3 py-1.5 rounded-full bg-blue-500/90 backdrop-blur-sm text-white text-xs font-bold border border-white/10 shadow-lg flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Akan Datang
                            </span>
                        @elseif($activity->status == 'ongoing')
                            <span class="px-3 py-1.5 rounded-full bg-emerald-500/90 backdrop-blur-sm text-white text-xs font-bold border border-white/10 shadow-lg flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Berlangsung
                            </span>
                        @else
                            <span class="px-3 py-1.5 rounded-full bg-slate-700/90 backdrop-blur-sm text-slate-300 text-xs font-bold border border-white/10 shadow-lg">
                                Selesai
                            </span>
                        @endif
                    </div>

                    {{-- Image --}}
                    <div class="aspect-[4/3] w-full overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent z-10"></div>
                        @if($activity->thumbnail)
                            <img src="{{ asset('storage/' . $activity->thumbnail) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="w-full h-full bg-slate-800 flex items-center justify-center text-slate-600">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="p-6 flex-1 flex flex-col relative z-20 -mt-6">
                        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 shadow-xl mb-4 grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider mb-0.5">Pelaksanaan</p>
                                <p class="text-sm font-bold text-white">{{ $activity->date_range_label }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-slate-400 font-medium uppercase tracking-wider mb-0.5">Peserta</p>
                                <p class="text-sm font-bold text-emerald-400">{{ $activity->participant_count ? $activity->participant_count . ' Orang' : '-' }}</p>
                            </div>
                        </div>

                        @if($activity->division)
                            <div class="mb-3">
                                <span class="text-xs font-bold text-emerald-500 uppercase tracking-wider">{{ $activity->division->name }}</span>
                            </div>
                        @endif

                        <h3 class="font-heading text-xl font-bold text-white mb-2 group-hover:text-emerald-400 transition-colors line-clamp-2">
                            {{ $activity->title }}
                        </h3>

                        <div class="flex items-start gap-2 mt-auto pt-4 text-sm text-slate-400">
                            <svg class="w-4 h-4 shrink-0 mt-0.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="line-clamp-1">{{ $activity->location }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-20 border border-dashed border-slate-800 rounded-3xl text-center bg-slate-900/30">
                    <svg class="w-16 h-16 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <h3 class="text-xl font-bold text-white mb-2">Tidak ada kegiatan</h3>
                    <p class="text-slate-400">Belum ada jadwal kegiatan yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($activities->hasPages())
            <div class="mt-12">
                {{ $activities->links() }}
            </div>
        @endif
    </div>
</section>

@endsection
