@extends('frontend.layouts.app')

@section('title', 'Pendaftaran Anggota Baru MATEPALA')

@section('content')

<section class="min-h-screen relative flex items-center pt-24 pb-12 overflow-hidden">
    {{-- Background --}}
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1504280390267-331047c66d25?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay opacity-30"></div>
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
    </div>

    {{-- Decor --}}
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-emerald-500/20 rounded-full blur-[100px] pointer-events-none z-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            {{-- Info Col --}}
            <div class="lg:col-span-5 text-center lg:text-left">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-bold text-sm mb-6 shadow-[0_0_20px_rgba(16,185,129,0.2)]">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 mr-2 animate-pulse"></span>
                    @if($activePeriod)
                        Pendaftaran Dibuka
                    @else
                        Pendaftaran Ditutup
                    @endif
                </div>

                <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                    Mari Bergabung<br>Bersama <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-400">MATEPALA</span>
                </h1>
                
                <p class="text-slate-300 text-lg mb-8 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Jadikan alam sebagai guru terbaikmu. Temukan pengalaman petualangan tak terlupakan, persaudaraan tanpa batas, dan berkontribusi nyata untuk pelestarian lingkungan.
                </p>

                @if($activePeriod)
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 inline-block text-left mb-8 shadow-xl">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Detail Periode</p>
                        <h3 class="text-xl font-bold text-white mb-4">{{ $activePeriod->name }}</h3>
                        
                        <div class="space-y-4 text-sm text-slate-300">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center shrink-0 text-emerald-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-white">Batas Pendaftaran</p>
                                    <p>{{ $activePeriod->end_date->format('d F Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 text-center shadow-xl">
                        <svg class="w-12 h-12 text-slate-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <h3 class="text-xl font-bold text-white mb-2">Mohon Maaf</h3>
                        <p class="text-slate-400">Saat ini tidak ada periode pendaftaran anggota baru yang sedang dibuka. Pantau terus informasi selanjutnya di sosial media kami.</p>
                    </div>
                @endif
            </div>

            {{-- Form Col --}}
            <div class="lg:col-span-7">
                @if($activePeriod)
                    <div class="bg-slate-900/80 backdrop-blur-md border border-slate-700 rounded-3xl p-6 md:p-8 shadow-2xl relative overflow-hidden">
                        {{-- Top border gradient --}}
                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>

                        <h2 class="font-heading text-2xl font-bold text-white mb-6">Formulir Pendaftaran</h2>

                        @if ($errors->any())
                            <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl mb-6 text-sm">
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('recruitment.store') }}" method="POST" class="space-y-5">
                            @csrf
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required 
                                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500 transition-shadow">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">NPM</label>
                                    <input type="text" name="student_id" value="{{ old('student_id') }}" required 
                                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500 transition-shadow">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Email Aktif</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required 
                                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500 transition-shadow">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">No. WhatsApp</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 081234567890"
                                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500 transition-shadow">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Alasan Mengikuti MATEPALA</label>
                                <textarea name="reason" rows="4" required 
                                          class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500 transition-shadow">{{ old('reason') }}</textarea>
                                <p class="text-xs text-slate-500 mt-1">Ceritakan secara singkat motivasi Anda.</p>
                            </div>

                            <div class="pt-4 flex items-center justify-between">
                                <p class="text-xs text-slate-400 font-medium">Pastikan data yang Anda masukkan benar.</p>
                                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-6 py-3 text-sm font-bold text-white hover:bg-emerald-400 transition-all shadow-[0_0_15px_rgba(16,185,129,0.3)] hover:shadow-[0_0_25px_rgba(16,185,129,0.5)] transform hover:-translate-y-0.5">
                                    Kirim Pendaftaran
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    {{-- Graphic placeholder if closed --}}
                    <div class="w-full max-w-lg mx-auto opacity-50 grayscale mix-blend-luminosity hover:grayscale-0 hover:opacity-100 transition-all duration-700">
                        <img src="https://images.unsplash.com/photo-1551632811-561732d1e306?q=80&w=1000&auto=format&fit=crop" alt="Mountain" class="rounded-3xl border border-slate-800 shadow-2xl">
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

@endsection
