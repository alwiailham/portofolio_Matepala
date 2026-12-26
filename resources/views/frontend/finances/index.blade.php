@extends('frontend.layouts.app')

@section('title', 'Transparansi Uang Kas — MATEPALA')

@section('content')

{{-- Header --}}
<section class="pt-24 pb-12 lg:pt-32 lg:pb-16 bg-slate-900 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4 border border-emerald-500/20">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Akuntabilitas & Keterbukaan
        </span>
        <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-6">Transparansi Uang Kas</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
            Laporan terbuka arus uang masuk dan uang keluar kas organisasi MATEPALA agar dapat dipantau dan diawasi bersama secara berkala.
        </p>
    </div>
</section>

{{-- Content --}}
<section class="py-12 bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            {{-- Saldo Saat Ini --}}
            <div class="bg-gradient-to-br from-slate-900 to-slate-900/80 border border-slate-800 rounded-3xl p-6 shadow-xl relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Sisa Saldo Kas Tersedia</span>
                    <div class="h-10 w-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                </div>
                <p class="font-heading text-3xl sm:text-4xl font-extrabold text-white">
                    Rp {{ number_format($stats['balance'], 0, ',', '.') }}
                </p>
                <div class="mt-3 flex items-center gap-2 text-xs text-slate-400">
                    <span class="w-2 h-2 rounded-full {{ $stats['balance'] >= 0 ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                    <span>
                        @if($selectedPeriodId === 'all')
                            Akumulasi Seluruh Periode
                        @else
                            {{ $periods->firstWhere('id', $selectedPeriodId)?->name ?? 'Periode Aktif' }}
                        @endif
                    </span>
                </div>
            </div>

            {{-- Total Uang Masuk --}}
            <div class="bg-gradient-to-br from-slate-900 to-slate-900/80 border border-slate-800 rounded-3xl p-6 shadow-xl relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">Total Uang Masuk</span>
                    <div class="h-10 w-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                    </div>
                </div>
                <p class="font-heading text-3xl sm:text-4xl font-extrabold text-emerald-400">
                    + Rp {{ number_format($stats['income'], 0, ',', '.') }}
                </p>
                <p class="mt-3 text-xs text-slate-400">Iuran anggota, donasi, bantuan & danus</p>
            </div>

            {{-- Total Uang Keluar --}}
            <div class="bg-gradient-to-br from-slate-900 to-slate-900/80 border border-slate-800 rounded-3xl p-6 shadow-xl relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-400">Total Uang Keluar</span>
                    <div class="h-10 w-10 rounded-2xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                    </div>
                </div>
                <p class="font-heading text-3xl sm:text-4xl font-extrabold text-rose-400">
                    - Rp {{ number_format($stats['expense'], 0, ',', '.') }}
                </p>
                <p class="mt-3 text-xs text-slate-400">Kegiatan, operasional & logistik alat</p>
            </div>
        </div>

        {{-- Filters Bar --}}
        <div class="mb-8 rounded-2xl border border-slate-800 bg-slate-900/80 backdrop-blur-sm p-4">
            <form method="GET" action="{{ route('finances.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-4">
                {{-- Periode Filter --}}
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <span class="text-xs font-semibold text-slate-400 whitespace-nowrap">Filter Periode:</span>
                    <select name="period_id" onchange="this.form.submit()" class="rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-xs text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="all" @selected($selectedPeriodId === 'all')>Semua Periode</option>
                        @foreach($periods as $period)
                            <option value="{{ $period->id }}" @selected($selectedPeriodId == $period->id)>
                                {{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Type Filter Pills --}}
                <div class="flex items-center gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
                    <a href="{{ route('finances.index', array_merge(request()->except('type'), [])) }}" 
                       class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors {{ !request('type') ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                        Semua Transaksi
                    </a>
                    <a href="{{ route('finances.index', array_merge(request()->except('type'), ['type' => 'income'])) }}" 
                       class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors {{ request('type') === 'income' ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                        Uang Masuk
                    </a>
                    <a href="{{ route('finances.index', array_merge(request()->except('type'), ['type' => 'expense'])) }}" 
                       class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors {{ request('type') === 'expense' ? 'bg-rose-500 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                        Uang Keluar
                    </a>
                </div>
            </form>
        </div>

        {{-- Transactions Table --}}
        <div class="rounded-3xl border border-slate-800 bg-slate-900/90 overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-950/60 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Jenis</th>
                            <th class="px-6 py-4 text-right">Nominal</th>
                            <th class="px-6 py-4 text-center">Bukti Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @forelse($transactions as $trx)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-400 font-medium">
                                    {{ $trx->transaction_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-white text-sm">{{ $trx->title }}</p>
                                    @if($trx->description)
                                        <p class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $trx->description }}</p>
                                    @endif
                                    @if($trx->period)
                                        <span class="text-[10px] text-slate-500 block mt-0.5">{{ $trx->period->name }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="rounded-full bg-slate-800 border border-slate-700/80 px-3 py-1 text-xs text-slate-300">
                                        {{ $trx->category ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($trx->isIncome())
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-semibold text-emerald-400 border border-emerald-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            Uang Masuk
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/10 px-2.5 py-1 text-xs font-semibold text-rose-400 border border-rose-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                            Uang Keluar
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-extrabold text-sm {{ $trx->isIncome() ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $trx->isIncome() ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($trx->receipt)
                                        <button type="button" 
                                                @click="$dispatch('open-preview', '{{ asset('storage/' . $trx->receipt) }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-medium text-slate-300 hover:text-white transition-colors border border-slate-700">
                                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Lihat Bukti
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-600">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center text-slate-500">
                                    <svg class="mx-auto w-12 h-12 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    <p class="text-base font-medium text-slate-400">Belum ada transaksi kas pada filter ini</p>
                                    <p class="text-xs text-slate-500 mt-1">Seluruh transaksi uang masuk dan keluar akan tampil di sini setelah dicatat oleh bendahara.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
            <div class="border-t border-slate-800 px-6 py-4">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>

    </div>
</section>

{{-- Receipt Preview Modal --}}
<div x-data="{ open: false, imgUrl: '' }" 
     @open-preview.window="open = true; imgUrl = $event.detail"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"></div>
        <div x-show="open" class="relative transform overflow-hidden rounded-3xl bg-slate-900 border border-slate-800 p-3 shadow-2xl max-w-lg w-full">
            <div class="flex justify-between items-center px-4 py-2 border-b border-slate-800 mb-2">
                <span class="text-xs font-bold text-white">Bukti Kwitansi / Struk</span>
                <button type="button" @click="open = false" class="text-slate-400 hover:text-white text-sm font-bold">✕ Tutup</button>
            </div>
            <div class="p-2 bg-slate-950 rounded-2xl flex items-center justify-center overflow-hidden">
                <img :src="imgUrl" alt="Bukti Kwitansi" class="max-h-[70vh] object-contain rounded-xl">
            </div>
        </div>
    </div>
</div>

@endsection

