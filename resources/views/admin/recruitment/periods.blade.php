@extends('admin.layouts.app')

@section('title', 'Kelola Periode Rekrutmen')
@section('page-header', true)
@section('page-title', 'Kelola Periode Rekrutmen')
@section('page-subtitle', 'Buat dan atur jadwal penerimaan anggota baru MATEPALA')
@section('page-actions')
    <button @click="$dispatch('open-modal', 'create-period')"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Buat Periode
    </button>
@endsection

@section('content')

{{-- Table --}}
<div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-800 text-left">
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Nama Periode / Angkatan</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Jadwal Pelaksanaan</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Pendaftar / Kuota</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($periods as $period)
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="px-5 py-4">
                    <p class="font-bold text-white">{{ $period->name }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">Tahun: {{ $period->year }}</p>
                </td>
                <td class="px-5 py-4 text-slate-300">
                    <div>
                        <span class="text-xs text-slate-400 block mb-0.5">Pendaftaran:</span>
                        {{ $period->start_date->format('d M Y') }} - {{ $period->end_date->format('d M Y') }}
                    </div>
                </td>
                <td class="px-5 py-4">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-emerald-400">{{ $period->applicants_count }}</span>
                        <span class="text-slate-500">/</span>
                        <span class="text-slate-400">{{ $period->quota ?? '∞' }}</span>
                    </div>
                </td>
                <td class="px-5 py-4">
                    @if ($period->is_open)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/15 text-emerald-400 px-2.5 py-1 text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Pendaftaran Dibuka
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-500/15 text-slate-400 px-2.5 py-1 text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                            Ditutup
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.recruitment.applicants', ['period_id' => $period->id]) }}"
                           class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700 font-medium transition-colors border border-slate-700">
                            Lihat Pendaftar
                        </a>
                        <button type="button" 
                                @click="$dispatch('open-modal', 'edit-period-{{ $period->id }}')"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-700 transition-colors" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        
                        <form action="{{ route('admin.recruitment.periods.toggle', $period) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="p-1.5 rounded-lg {{ $period->is_open ? 'text-amber-400 hover:bg-amber-400/10' : 'text-emerald-400 hover:bg-emerald-400/10' }}" 
                                    title="{{ $period->is_open ? 'Tutup Pendaftaran' : 'Buka Pendaftaran' }}">
                                @if($period->is_open)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </button>
                        </form>

                        <form action="{{ route('admin.recruitment.periods.destroy', $period) }}" method="POST" onsubmit="return confirm('Hapus periode ini? Semua data terkait mungkin akan terpengaruh.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:bg-red-500/10 transition-colors" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>

                        {{-- Edit Modal --}}
                        <div x-data="{ open: false }" 
                             @open-modal.window="if ($event.detail === 'edit-period-{{ $period->id }}') open = true"
                             x-show="open" 
                             class="fixed inset-0 z-50 overflow-y-auto text-left" 
                             x-cloak>
                            <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                                <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
                                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                                    <form action="{{ route('admin.recruitment.periods.update', $period) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="px-6 py-5 border-b border-slate-800">
                                            <h3 class="text-lg font-bold text-white">Edit Periode</h3>
                                        </div>
                                        <div class="px-6 py-5 space-y-4">
                                            <div>
                                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama/Angkatan</label>
                                                <input type="text" name="name" required value="{{ $period->name }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                            </div>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Tahun</label>
                                                    <input type="number" name="year" required value="{{ $period->year }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Kuota</label>
                                                    <input type="number" name="quota" value="{{ $period->quota }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Mulai</label>
                                                    <input type="date" name="start_date" required value="{{ $period->start_date->format('Y-m-d') }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Tutup</label>
                                                    <input type="date" name="end_date" required value="{{ $period->end_date->format('Y-m-d') }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                                            <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Batal</button>
                                            <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-16 text-center text-slate-500">
                    <svg class="mx-auto w-12 h-12 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p>Belum ada periode rekrutmen.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($periods->hasPages())
    <div class="border-t border-slate-800 px-5 py-4">
        {{ $periods->links() }}
    </div>
    @endif
</div>

{{-- Create Modal Component Dummy (For UI completeness) --}}
<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'create-period') open = true"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>

        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            
            <form action="{{ route('admin.recruitment.periods.store') }}" method="POST">
                @csrf
                <div class="px-6 py-5 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Buat Periode Baru</h3>
                </div>
                
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama/Angkatan</label>
                        <input type="text" name="name" required placeholder="Contoh: Pendidikan Dasar Angkatan 20"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tahun</label>
                            <input type="number" name="year" required value="{{ date('Y') }}"
                                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Kuota (Opsional)</label>
                            <input type="number" name="quota" placeholder="∞"
                                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Mulai Pendaftaran</label>
                            <input type="date" name="start_date" required
                                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tutup Pendaftaran</label>
                            <input type="date" name="end_date" required
                                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div class="pt-2">
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_open" checked class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500">
                            <span class="text-sm font-medium text-slate-300">Langsung Buka Pendaftaran</span>
                        </label>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
