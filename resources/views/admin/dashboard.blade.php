@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-header')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang kembali, ' . auth()->user()->name . '! 👋')
@endsection

@section('content')

{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    {{-- Posts Stat --}}
    <div class="stat-card rounded-2xl p-5 col-span-1">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2.5 rounded-xl bg-blue-500/15">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">{{ $stats['posts'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Postingan</p>
    </div>

    {{-- Activities Stat --}}
    <div class="stat-card rounded-2xl p-5 col-span-1">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2.5 rounded-xl bg-emerald-500/15">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">{{ $stats['activities'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Kegiatan</p>
    </div>

    {{-- Members Stat --}}
    <div class="stat-card rounded-2xl p-5 col-span-1">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2.5 rounded-xl bg-violet-500/15">
                <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            @if($activePeriod)
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-violet-500/10 text-violet-300 font-medium truncate max-w-[110px]" title="{{ $activePeriod->name }}">
                    {{ $activePeriod->name }}
                </span>
            @endif
        </div>
        <p class="text-3xl font-bold text-white">{{ $stats['members'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Pengurus Aktif</p>
    </div>

    {{-- Gallery Stat --}}
    <div class="stat-card rounded-2xl p-5 col-span-1">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2.5 rounded-xl bg-pink-500/15">
                <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">{{ $stats['galleries'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Galeri</p>
    </div>

    {{-- Applicants Stat --}}
    <div class="stat-card rounded-2xl p-5 col-span-1">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2.5 rounded-xl bg-amber-500/15">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">{{ $stats['applicants'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Pendaftar</p>
    </div>

    {{-- Equipment Stat --}}
    <div class="stat-card rounded-2xl p-5 col-span-1">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2.5 rounded-xl bg-teal-500/15">
                <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">{{ $stats['equipment'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Unit Alat</p>
    </div>
</div>

{{-- Recruitment Banner --}}
@if ($openRecruitment)
<div class="mb-6 flex items-center gap-4 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-6 py-4">
    <div class="p-2.5 rounded-xl bg-emerald-500/20">
        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
    </div>
    <div class="flex-1">
        <p class="font-semibold text-emerald-300 text-sm">Rekrutmen Sedang Dibuka!</p>
        <p class="text-xs text-emerald-400/70 mt-0.5">{{ $openRecruitment->name }} — Berakhir: {{ $openRecruitment->end_date->format('d M Y') }}</p>
    </div>
    <a href="{{ route('admin.recruitment.applicants') }}" class="shrink-0 rounded-lg bg-emerald-500 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-400 transition-colors">
        Lihat Pendaftar
    </a>
</div>
@endif

{{-- Quick Info Banner: Uang Kas --}}
<div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 rounded-2xl border border-slate-800 bg-slate-900 p-5 shadow-lg">
    <div class="flex items-center gap-4">
        <div class="p-3 rounded-xl bg-emerald-500/15 text-emerald-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Saldo Uang Kas ({{ $activePeriod?->name ?? 'Semua Periode' }})</p>
            <p class="text-2xl font-bold text-white mt-0.5">Rp {{ number_format($stats['cash_balance'], 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="flex items-center gap-3 w-full sm:w-auto">
        <a href="{{ route('finances.index') }}" target="_blank" class="text-xs text-slate-400 hover:text-white px-3.5 py-2 rounded-xl border border-slate-700 hover:bg-slate-800 transition-colors">
            Halaman Publik ↗
        </a>
        <a href="{{ route('admin.finances.index') }}" class="text-xs font-semibold text-white px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
            Kelola Transaksi Kas →
        </a>
    </div>
</div>

{{-- Bottom Grid: Recent Posts + Recent Activities + Recent Applicants --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Recent Posts --}}
    <div class="xl:col-span-1 rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-800">
            <h3 class="text-sm font-semibold text-white">Postingan Terbaru</h3>
            <a href="{{ route('admin.posts.index') }}" class="text-xs text-emerald-400 hover:text-emerald-300">Lihat semua →</a>
        </div>
        <div class="divide-y divide-slate-800">
            @forelse ($latestPosts as $post)
            <div class="flex items-start gap-3 p-4">
                <div class="h-9 w-9 shrink-0 rounded-lg overflow-hidden bg-slate-800">
                    @if ($post->thumbnail)
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" class="h-full w-full object-cover" alt="">
                    @else
                        <div class="h-full w-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white font-medium leading-tight truncate">{{ $post->title }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $post->created_at->diffForHumans() }}</p>
                </div>
                <span @class([
                    'shrink-0 rounded-full px-2 py-0.5 text-xs font-medium',
                    'bg-emerald-500/15 text-emerald-400' => $post->status === 'published',
                    'bg-amber-500/15 text-amber-400'     => $post->status === 'draft',
                    'bg-slate-500/15 text-slate-400'     => $post->status === 'archived',
                ])>
                    {{ ucfirst($post->status) }}
                </span>
            </div>
            @empty
            <div class="py-10 text-center text-sm text-slate-500">Belum ada postingan</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="xl:col-span-1 rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-800">
            <h3 class="text-sm font-semibold text-white">Kegiatan Terbaru</h3>
            <a href="{{ route('admin.activities.index') }}" class="text-xs text-emerald-400 hover:text-emerald-300">Lihat semua →</a>
        </div>
        <div class="divide-y divide-slate-800">
            @forelse ($latestActivities as $activity)
            <div class="flex items-start gap-3 p-4">
                <div class="shrink-0 flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-500/10">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white font-medium leading-tight truncate">{{ $activity->title }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $activity->division?->name ?? 'Umum' }} • {{ $activity->activity_date->format('d M Y') }}</p>
                </div>
                <span @class([
                    'shrink-0 rounded-full px-2 py-0.5 text-xs font-medium',
                    'bg-blue-500/15 text-blue-400'      => $activity->status === 'upcoming',
                    'bg-emerald-500/15 text-emerald-400' => $activity->status === 'completed',
                    'bg-amber-500/15 text-amber-400'     => $activity->status === 'ongoing',
                    'bg-red-500/15 text-red-400'         => $activity->status === 'cancelled',
                ])>
                    {{ ucfirst($activity->status) }}
                </span>
            </div>
            @empty
            <div class="py-10 text-center text-sm text-slate-500">Belum ada kegiatan</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Applicants --}}
    <div class="xl:col-span-1 rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-slate-800">
            <h3 class="text-sm font-semibold text-white">Pendaftar Terbaru</h3>
            <a href="{{ route('admin.recruitment.applicants') }}" class="text-xs text-emerald-400 hover:text-emerald-300">Lihat semua →</a>
        </div>
        <div class="divide-y divide-slate-800">
            @forelse ($latestApplicants as $applicant)
            <div class="flex items-center gap-3 p-4">
                <div class="h-9 w-9 shrink-0 rounded-full bg-gradient-to-br from-slate-600 to-slate-700 flex items-center justify-center text-xs font-bold text-white">
                    {{ substr($applicant->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white font-medium truncate">{{ $applicant->name }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $applicant->student_id }} • {{ $applicant->created_at->diffForHumans() }}</p>
                </div>
                <span @class([
                    'shrink-0 rounded-full px-2 py-0.5 text-xs font-medium',
                    'bg-slate-500/15 text-slate-400'     => $applicant->status === 'pending',
                    'bg-blue-500/15 text-blue-400'       => $applicant->status === 'interview',
                    'bg-emerald-500/15 text-emerald-400' => $applicant->status === 'accepted',
                    'bg-red-500/15 text-red-400'         => $applicant->status === 'rejected',
                ])>
                    {{ ucfirst($applicant->status) }}
                </span>
            </div>
            @empty
            <div class="py-10 text-center text-sm text-slate-500">Belum ada pendaftar</div>
            @endforelse
        </div>
    </div>

</div>
@endsection
