@extends('admin.layouts.app')

@section('title', 'Daftar Anggota')
@section('page-header', true)
@section('page-title', 'Anggota Organisasi')
@section('page-subtitle', 'Kelola data anggota kepengurusan MATEPALA')
@section('page-actions')
    <div class="flex items-center gap-2">
        @if($periods->count() > 1)
            <button type="button" @click="$dispatch('open-modal', 'duplicate-members')"
                    class="flex items-center gap-2 rounded-xl bg-slate-800 border border-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-700 transition-colors">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/>
                </svg>
                Salin dari Periode Lain
            </button>
        @endif
        <a href="{{ route('admin.members.create') }}"
           class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Tambah Anggota
        </a>
    </div>
@endsection

@section('content')

{{-- Filters --}}
<div class="mb-6 flex flex-col sm:flex-row gap-3">
    <form method="GET" class="flex flex-1 flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Periode Kepengurusan</label>
            <select name="period_id" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500" onchange="this.form.submit()">
                @foreach($periods as $period)
                    <option value="{{ $period->id }}" @selected($activePeriodId == $period->id)>{{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}</option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Divisi</label>
            <select name="division_id" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Divisi</option>
                @foreach($divisions as $division)
                    <option value="{{ $division->id }}" @selected(request('division_id') == $division->id)>{{ $division->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Level Posisi</label>
            <select name="position_level" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Level</option>
                <option value="inti" @selected(request('position_level') === 'inti')>Pengurus Inti</option>
                <option value="divisi" @selected(request('position_level') === 'divisi')>Anggota Divisi</option>
            </select>
        </div>
        
        <button type="submit" class="rounded-xl bg-slate-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-600 transition-colors">
            Filter
        </button>
        
        @if (request()->hasAny(['division_id', 'position_level']))
            <a href="{{ route('admin.members.index') }}" class="rounded-xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/20 transition-colors">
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
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Profil Anggota</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Jabatan</th>
                <th class="hidden md:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Divisi</th>
                <th class="hidden lg:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($members as $member)
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 shrink-0 rounded-full overflow-hidden bg-slate-800 border-2 border-slate-700">
                            @if ($member->photo)
                                <img src="{{ asset('storage/' . $member->photo) }}" class="h-full w-full object-cover" alt="">
                            @else
                                <div class="h-full w-full flex items-center justify-center bg-gradient-to-br from-emerald-400 to-teal-500 text-white font-bold">
                                    {{ substr($member->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-white truncate">{{ $member->name }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $member->student_id ?? 'NIM/NPA belum diisi' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4">
                    <p class="text-slate-300 font-medium">{{ $member->position }}</p>
                    <span @class([
                        'inline-block mt-1 rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider',
                        'bg-violet-500/15 text-violet-400' => $member->position_level === 'inti',
                        'bg-slate-700 text-slate-300'      => $member->position_level === 'divisi',
                    ])>
                        {{ $member->position_level === 'inti' ? 'Pengurus Inti' : 'Divisi' }}
                    </span>
                </td>
                <td class="hidden md:table-cell px-5 py-4">
                    @if ($member->division)
                        <span class="rounded-full bg-slate-700 px-2.5 py-1 text-xs font-medium text-slate-300">
                            {{ $member->division->name }}
                        </span>
                    @else
                        <span class="text-slate-500 italic text-xs">—</span>
                    @endif
                </td>
                <td class="hidden lg:table-cell px-5 py-4">
                    @if ($member->is_active)
                        <span class="flex items-center gap-1.5 text-xs font-medium text-emerald-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 text-xs font-medium text-slate-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span> Nonaktif
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.members.edit', $member) }}"
                           class="flex items-center justify-center h-8 w-8 rounded-lg bg-slate-700 text-slate-300 hover:text-white hover:bg-slate-600 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.members.destroy', $member) }}"
                              onsubmit="return confirm('Yakin ingin menghapus anggota ini dari kepengurusan?')">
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p>Belum ada data anggota pada periode ini</p>
                    <div class="mt-3 flex items-center justify-center gap-3">
                        <a href="{{ route('admin.members.create') }}" class="text-sm text-emerald-400 hover:text-emerald-300 font-medium">+ Tambah anggota baru</a>
                        @if($periods->count() > 1)
                            <span class="text-slate-600">•</span>
                            <button type="button" @click="$dispatch('open-modal', 'duplicate-members')" class="text-sm text-slate-400 hover:text-white underline">
                                Salin pengurus dari periode lain
                            </button>
                        @endif
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($members->hasPages())
    <div class="border-t border-slate-800 px-5 py-4">
        {{ $members->links() }}
    </div>
    @endif
</div>

{{-- Duplicate Members Modal --}}
<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'duplicate-members') open = true"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
            <form action="{{ route('admin.members.duplicate') }}" method="POST">
                @csrf
                <div class="px-6 py-5 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Salin Data Pengurus</h3>
                    <p class="text-xs text-slate-400 mt-1">Duplikasi susunan pengurus dari periode sebelumnya ke periode ini.</p>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Salin dari Periode (Sumber)</label>
                        <select name="source_period_id" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                            @foreach($periods as $p)
                                @if($p->id != $activePeriodId)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Salin ke Periode (Tujuan)</label>
                        <select name="target_period_id" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}" @selected($activePeriodId == $p->id)>{{ $p->name }} {{ $p->id == $activePeriodId ? '(Sedang Dipilih)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="p-3.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-xs text-amber-300 leading-relaxed">
                        ⚠️ Data pengurus (nama, divisi, jabatan, foto) akan disalin ke periode tujuan. Anda dapat menyesuaikan atau mengubah kembali data masing-masing pengurus setelah proses selesai.
                    </div>
                </div>
                <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">Salin Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
