@extends('admin.layouts.app')

@section('title', 'Kegiatan')
@section('page-header', true)
@section('page-title', 'Kegiatan Organisasi')
@section('page-subtitle', 'Kelola agenda, acara, dan laporan kegiatan MATEPALA')
@section('page-actions')
    <a href="{{ route('admin.activities.create') }}"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Kegiatan Baru
    </a>
@endsection

@section('content')

{{-- Filters --}}
<div class="mb-6 flex flex-col sm:flex-row gap-3">
    <form method="GET" class="flex flex-1 flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan..."
               class="flex-1 min-w-[200px] rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
        
        <select name="status" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Status</option>
            <option value="upcoming"  @selected(request('status') === 'upcoming')>Akan Datang</option>
            <option value="ongoing"   @selected(request('status') === 'ongoing')>Sedang Berjalan</option>
            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
        </select>
        
        <select name="division_id" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Divisi</option>
            @foreach($divisions as $division)
                <option value="{{ $division->id }}" @selected(request('division_id') == $division->id)>{{ $division->name }}</option>
            @endforeach
        </select>
        
        <button type="submit" class="rounded-xl bg-slate-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-600 transition-colors">
            Filter
        </button>
        
        @if (request()->hasAny(['search', 'status', 'division_id']))
            <a href="{{ route('admin.activities.index') }}" class="rounded-xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/20 transition-colors">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-800 text-left">
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Kegiatan</th>
                <th class="hidden md:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Pelaksanaan</th>
                <th class="hidden lg:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Divisi</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($activities as $activity)
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 shrink-0 rounded-lg overflow-hidden bg-slate-800">
                            @if ($activity->thumbnail)
                                <img src="{{ asset('storage/' . $activity->thumbnail) }}" class="h-full w-full object-cover" alt="">
                            @else
                                <div class="h-full w-full flex items-center justify-center text-slate-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-white truncate max-w-[200px]">{{ $activity->title }}</p>
                            <p class="text-xs text-slate-400 mt-0.5 truncate max-w-[200px]">{{ $activity->location }}</p>
                        </div>
                    </div>
                </td>
                <td class="hidden md:table-cell px-5 py-4">
                    <p class="text-slate-300">{{ $activity->activity_date->format('d M Y') }}</p>
                    @if ($activity->activity_date_end)
                        <p class="text-xs text-slate-500">s/d {{ $activity->activity_date_end->format('d M Y') }}</p>
                    @endif
                </td>
                <td class="hidden lg:table-cell px-5 py-4">
                    @if ($activity->division)
                        <span class="rounded-full bg-slate-700 px-2.5 py-1 text-xs font-medium text-slate-300">
                            {{ $activity->division->name }}
                        </span>
                    @else
                        <span class="text-slate-500 italic text-xs">Umum</span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    <span @class([
                        'rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap',
                        'bg-blue-500/15 text-blue-400'      => $activity->status === 'upcoming',
                        'bg-amber-500/15 text-amber-400'    => $activity->status === 'ongoing',
                        'bg-emerald-500/15 text-emerald-400' => $activity->status === 'completed',
                        'bg-red-500/15 text-red-400'        => $activity->status === 'cancelled',
                    ])>
                        {{ ucfirst($activity->status) }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.activities.edit', $activity) }}"
                           class="flex items-center justify-center h-8 w-8 rounded-lg bg-slate-700 text-slate-300 hover:text-white hover:bg-slate-600 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}"
                              onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="flex items-center justify-center h-8 w-8 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-colors" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-16 text-center text-slate-500">
                    <svg class="mx-auto w-12 h-12 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p>Belum ada kegiatan</p>
                    <a href="{{ route('admin.activities.create') }}" class="inline-block mt-3 text-sm text-emerald-400 hover:text-emerald-300">+ Buat kegiatan baru</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($activities->hasPages())
    <div class="border-t border-slate-800 px-5 py-4">
        {{ $activities->links() }}
    </div>
    @endif
</div>
@endsection
