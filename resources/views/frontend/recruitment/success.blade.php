@extends('frontend.layouts.app')

@section('title', 'Pendaftaran Berhasil - MATEPALA')

@section('content')

<section class="min-h-[80vh] relative flex items-center justify-center pt-24 pb-12 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-emerald-500/10 rounded-full blur-[120px] pointer-events-none z-0"></div>
    </div>

    <div class="max-w-xl mx-auto px-4 relative z-20 text-center">
        
        <div class="w-24 h-24 mx-auto rounded-full bg-emerald-500/20 border-2 border-emerald-500 flex items-center justify-center text-emerald-400 mb-8 animate-[bounce_2s_infinite]">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>

        <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-6">Pendaftaran Berhasil!</h1>
        
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl mb-8">
            <p class="text-slate-300 text-lg leading-relaxed mb-6">
                Terima kasih telah mendaftar. Data Anda telah kami terima dan akan segera diproses oleh panitia.
            </p>
            <div class="bg-slate-950 rounded-2xl p-4 border border-slate-800">
                <p class="text-sm text-slate-400 mb-2">Langkah Selanjutnya:</p>
                <ol class="text-sm text-white space-y-2 list-decimal list-inside text-left marker:text-emerald-500">
                    <li>Cek pesan konfirmasi di WhatsApp atau Email Anda.</li>
                    <li>Tunggu informasi jadwal wawancara dari panitia.</li>
                    <li>Persiapkan diri fisik dan mental Anda.</li>
                </ol>
            </div>
        </div>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-800 border border-slate-700 px-6 py-3 text-sm font-bold text-white hover:bg-slate-700 hover:text-emerald-400 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Beranda
        </a>

    </div>
</section>

@endsection
