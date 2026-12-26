@extends('admin.layouts.app')

@section('title', 'Overview Rekrutmen')
@section('page-header', true)
@section('page-title', 'Overview Rekrutmen')
@section('page-subtitle', 'Pantau status dan data pendaftar anggota baru MATEPALA')
@section('page-actions')
    <a href="{{ route('admin.recruitment.periods') }}"
       class="flex items-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-700 transition-colors border border-slate-700">
        Kelola Periode
    </a>
    <a href="{{ route('admin.recruitment.applicants') }}"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        Data Pendaftar
    </a>
@endsection

@section('content')

{{-- Active Period Alert --}}
@if ($openPeriod)
    <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="p-3 rounded-xl bg-emerald-500/20 shrink-0">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    {{ $openPeriod->name }} Sedang Berlangsung!
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                </h3>
                <p class="text-sm text-emerald-100 mt-1">Periode Pendaftaran: {{ $openPeriod->start_date->format('d M Y') }} - {{ $openPeriod->end_date->format('d M Y') }}</p>
                <div class="mt-3 flex gap-4 text-xs font-medium">
                    <div class="bg-slate-900/50 rounded-lg px-3 py-1.5 border border-emerald-500/20">
                        <span class="text-slate-400">Target:</span> <span class="text-white">{{ $openPeriod->quota ?? 'Tanpa Batas' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <a href="{{ route('admin.recruitment.applicants', ['period_id' => $openPeriod->id]) }}" class="shrink-0 rounded-xl bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors text-center">
            Lihat Pendaftar ({{ $openPeriod->applicants_count ?? 0 }})
        </a>
    </div>
@else
    <div class="mb-6 rounded-2xl border border-slate-700 bg-slate-800 p-5 flex items-center gap-4">
        <div class="p-3 rounded-xl bg-slate-700 shrink-0">
            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="font-bold text-white">Tidak ada rekrutmen yang sedang dibuka.</h3>
            <p class="text-sm text-slate-400 mt-0.5">Buka halaman Kelola Periode untuk membuat jadwal rekrutmen baru.</p>
        </div>
    </div>
@endif

{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-2 lg:col-span-1">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Total Pendaftar</p>
        <p class="text-3xl font-bold text-white">{{ number_format($stats['total']) }}</p>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-1 lg:col-span-1">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Pending</p>
        <p class="text-3xl font-bold text-slate-300">{{ number_format($stats['pending']) }}</p>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-1 lg:col-span-1">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Wawancara</p>
        <p class="text-3xl font-bold text-blue-400">{{ number_format($stats['interview']) }}</p>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-1 lg:col-span-1">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Diterima</p>
        <p class="text-3xl font-bold text-emerald-400">{{ number_format($stats['accepted']) }}</p>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-1 lg:col-span-1">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Ditolak</p>
        <p class="text-3xl font-bold text-red-400">{{ number_format($stats['rejected']) }}</p>
    </div>
</div>

{{-- Recent Periods Table --}}
<div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
    <div class="p-5 border-b border-slate-800 flex items-center justify-between">
        <h3 class="font-bold text-white">Riwayat Rekrutmen Terakhir</h3>
        <a href="{{ route('admin.recruitment.periods') }}" class="text-sm font-medium text-emerald-400 hover:text-emerald-300">Lihat Semua</a>
    </div>
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-800 text-left bg-slate-800/50">
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Nama Periode</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Pendaftar</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($periods->take(5) as $period)
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="px-5 py-4">
                    <p class="font-medium text-white">{{ $period->name }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">Tahun: {{ $period->year }}</p>
                </td>
                <td class="px-5 py-4 text-slate-300">
                    {{ $period->start_date->format('d M Y') }} - {{ $period->end_date->format('d M Y') }}
                </td>
                <td class="px-5 py-4">
                    @if ($period->is_open)
                        <span class="rounded-full bg-emerald-500/15 text-emerald-400 px-2.5 py-1 text-xs font-semibold">Dibuka</span>
                    @else
                        <span class="rounded-full bg-slate-500/15 text-slate-400 px-2.5 py-1 text-xs font-semibold">Ditutup</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-right">
                    <a href="{{ route('admin.recruitment.applicants', ['period_id' => $period->id]) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700 font-medium transition-colors">
                        {{ $period->applicants_count }} Orang
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="py-10 text-center text-slate-500">Belum ada data rekrutmen.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
