@extends('frontend.layouts.app')

@section('title', 'Tentang MATEPALA')

@section('content')

{{-- Header Section --}}
<section class="relative pt-24 pb-16 lg:pt-32 lg:pb-24 overflow-hidden">
    <div class="absolute inset-0 bg-slate-900 z-0"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1522163182402-834f871fd851?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center mix-blend-luminosity opacity-10 z-0"></div>
    <div class="absolute bottom-0 inset-x-0 h-32 bg-gradient-to-t from-slate-950 to-transparent z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 text-center">
        <h1 class="font-heading text-4xl md:text-6xl font-bold text-white mb-6">Tentang Kami123</h1>
        <p class="text-lg md:text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
            Mengenal lebih dekat MATEPALA, visi, misi, dan para penggerak roda organisasi.
        </p>
    </div>
</section>

{{-- Profile Section --}}
<section class="py-16 md:py-24 bg-slate-950 relative border-b border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-24 items-center">
            
            <div class="lg:col-span-5 relative">
                <div class="absolute -inset-4 bg-gradient-to-tr from-emerald-500/20 to-teal-500/20 rounded-3xl blur-2xl z-0"></div>
                <div class="relative z-10 aspect-square rounded-3xl overflow-hidden border border-slate-800 bg-slate-900 p-8 flex items-center justify-center">
                    @if(isset($profiles['org_logo']) && $profiles['org_logo']->value)
                        <img src="{{ asset('storage/' . $profiles['org_logo']->value) }}" alt="Logo MATEPALA" class="w-full h-full object-contain filter drop-shadow-[0_0_30px_rgba(16,185,129,0.3)]">
                    @else
                        <div class="w-48 h-48 rounded-full bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center text-white font-bold text-6xl shadow-[0_0_30px_rgba(16,185,129,0.3)]">M</div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-7">
                <h2 class="font-heading text-3xl md:text-4xl font-bold text-white mb-6">Sejarah & Profil</h2>
                <div class="prose prose-invert prose-emerald max-w-none text-slate-300">
                    <p class="text-lg leading-relaxed">
                        {{ $profiles['org_description']->value ?? 'MATEPALA adalah wadah bagi mahasiswa yang memiliki kepedulian terhadap kelestarian alam dan lingkungan hidup. Melalui berbagai kegiatan petualangan dan pengabdian, kami membentuk karakter generasi muda yang tangguh, berwawasan lingkungan, dan memiliki solidaritas yang tinggi.' }}
                    </p>
                    @if(isset($profiles['org_established']) && $profiles['org_established']->value)
                        <div class="mt-8 inline-flex items-center gap-3 px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm font-medium text-emerald-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Didirikan Sejak: {{ $profiles['org_established']->value }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Vision & Mission Section --}}
<section class="py-16 md:py-24 bg-slate-900 relative border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">
            
            {{-- Vision --}}
            <div class="rounded-3xl bg-slate-950 border border-slate-800 p-8 md:p-12 relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-5">
                    <svg class="w-32 h-32 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2zm0 4.6l6.3 12.6H5.7L12 6.6z"/></svg>
                </div>
                <div class="relative z-10">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h2 class="font-heading text-2xl md:text-3xl font-bold text-white mb-6">Visi</h2>
                    <p class="text-lg text-slate-300 leading-relaxed font-light">
                        {{ $profiles['org_vision']->value ?? 'Menjadi organisasi pencinta alam yang terdepan dalam mencetak kader konservasi yang berkarakter, mandiri, dan berwawasan lingkungan berkelanjutan.' }}
                    </p>
                </div>
            </div>

            {{-- Mission --}}
            <div class="rounded-3xl bg-slate-950 border border-slate-800 p-8 md:p-12 relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-5">
                    <svg class="w-32 h-32 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="relative z-10">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                    </div>
                    <h2 class="font-heading text-2xl md:text-3xl font-bold text-white mb-6">Misi</h2>
                    <ul class="space-y-4 text-slate-300 text-lg">
                        @php
                            $missions = isset($profiles['org_mission']) ? json_decode($profiles['org_mission']->value, true) : [
                                'Menyelenggarakan kegiatan alam bebas yang aman dan terstruktur.',
                                'Berperan aktif dalam usaha pelestarian alam dan lingkungan hidup.',
                                'Membangun persaudaraan dan solidaritas antar anggota dan masyarakat.',
                                'Mengembangkan keterampilan kepecintaalaman, SAR, dan konservasi.'
                            ];
                        @endphp
                        @foreach($missions as $mission)
                            <li class="flex items-start gap-4">
                                <span class="shrink-0 mt-1.5 flex h-2 w-2 rounded-full bg-emerald-500"></span>
                                <span class="leading-relaxed">{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Structure Section --}}
<section class="py-16 md:py-24 bg-slate-950 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="font-heading text-sm font-bold text-emerald-400 uppercase tracking-widest mb-3">Struktur Kepengurusan</h2>
            <h3 class="font-heading text-3xl md:text-4xl font-bold text-white mb-4">Pengurus {{ $activePeriod->name ?? date('Y') }}</h3>
            @if($activePeriod)

            @endif
        </div>

        @if($intiMembers->isNotEmpty())
            <div class="mb-16">
                <h4 class="text-xl font-bold text-center text-white mb-10 pb-4 border-b border-slate-800 max-w-xs mx-auto">Pengurus Inti</h4>
                <div class="flex flex-wrap justify-center gap-8">
                    @foreach($intiMembers as $member)
                        <div class="w-48 text-center group">
                            <div class="w-32 h-32 mx-auto rounded-full overflow-hidden border-4 border-slate-800 mb-4 group-hover:border-emerald-500 transition-colors duration-300 relative">
                                @if($member->photo)
                                    <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-slate-800 flex items-center justify-center text-2xl font-bold text-slate-500 group-hover:text-emerald-400 transition-colors">{{ substr($member->name, 0, 1) }}</div>
                                @endif
                                <div class="absolute inset-0 bg-emerald-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 mix-blend-overlay"></div>
                            </div>
                            <h5 class="font-bold text-white mb-1 group-hover:text-emerald-400 transition-colors">{{ $member->name }}</h5>
                            <p class="text-sm text-emerald-500 font-medium mb-1">{{ $member->position }}</p>
                            @if($member->student_id)
                                <p class="text-xs text-slate-500 font-mono">{{ $member->student_id }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($divisionMembers->isNotEmpty())
            <div>
                <h4 class="text-xl font-bold text-center text-white mb-10 pb-4 border-b border-slate-800 max-w-xs mx-auto" id="divisi">Divisi</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    @foreach($divisionMembers as $divisionName => $members)
                        <div class="rounded-3xl border border-slate-800 bg-slate-900 p-6 hover:border-emerald-500/30 transition-colors">
                            <h5 class="text-lg font-bold text-white mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </span>
                                {{ $divisionName ?: 'Tanpa Divisi' }}
                            </h5>
                            
                            <div class="space-y-4">
                                @foreach($members as $member)
                                    <div class="flex items-center gap-4 group">
                                        <div class="w-12 h-12 shrink-0 rounded-full overflow-hidden bg-slate-800">
                                            @if($member->photo)
                                                <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-sm font-bold text-slate-500">{{ substr($member->name, 0, 1) }}</div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-medium text-slate-200 group-hover:text-emerald-400 transition-colors">{{ $member->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $member->position }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($intiMembers->isEmpty() && $divisionMembers->isEmpty())
            <div class="text-center text-slate-500 py-10 border border-dashed border-slate-800 rounded-3xl">
                Data kepengurusan periode ini belum tersedia.
            </div>
        @endif
    </div>
</section>

@endsection
