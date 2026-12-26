@extends('admin.layouts.app')

@section('title', 'Divisi')
@section('page-header', true)
@section('page-title', 'Divisi Organisasi')
@section('page-subtitle', 'Kelola divisi/bidang yang ada di MATEPALA')
@section('page-actions')
    <a href="{{ route('admin.divisions.create') }}"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Divisi
    </a>
@endsection

@section('content')

{{-- Cards Grid --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse ($divisions as $division)
        <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden flex flex-col hover:border-emerald-500/50 transition-colors">
            {{-- Header/Cover --}}
            <div class="h-32 bg-slate-800 relative">
                @if ($division->cover_image)
                    <img src="{{ asset('storage/' . $division->cover_image) }}" class="h-full w-full object-cover opacity-60" alt="{{ $division->name }}">
                @else
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-900 to-slate-900"></div>
                @endif
                
                {{-- Status Badge --}}
                <div class="absolute top-4 right-4">
                    @if ($division->is_active)
                        <span class="rounded-full bg-emerald-500/80 backdrop-blur-sm px-2.5 py-1 text-[10px] font-semibold text-white tracking-wider uppercase">
                            Aktif
                        </span>
                    @else
                        <span class="rounded-full bg-slate-500/80 backdrop-blur-sm px-2.5 py-1 text-[10px] font-semibold text-white tracking-wider uppercase">
                            Nonaktif
                        </span>
                    @endif
                </div>

                <div class="absolute bottom-4 left-4 right-4">
                    <h3 class="text-xl font-bold text-white shadow-sm">{{ $division->name }}</h3>
                </div>
            </div>

            {{-- Body --}}
            <div class="p-5 flex-1 flex flex-col">
                <p class="text-sm text-slate-400 line-clamp-3 flex-1 mb-4">
                    {{ $division->description ?: 'Belum ada deskripsi.' }}
                </p>

                <div class="flex items-center justify-between mt-auto pt-4 border-t border-slate-800">
                    <div class="flex items-center gap-2 text-sm text-slate-300">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $division->members_count }} Anggota</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.divisions.edit', $division) }}" 
                           class="p-2 rounded-lg text-slate-400 hover:text-emerald-400 hover:bg-emerald-400/10 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.divisions.destroy', $division) }}" onsubmit="return confirm('Yakin ingin menghapus divisi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-400/10 transition-colors" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full py-16 text-center text-slate-500 border border-dashed border-slate-700 rounded-2xl">
            <svg class="mx-auto w-12 h-12 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            <p>Belum ada divisi yang ditambahkan</p>
            <a href="{{ route('admin.divisions.create') }}" class="inline-block mt-3 text-sm text-emerald-400 hover:text-emerald-300">+ Tambah divisi baru</a>
        </div>
    @endforelse
</div>
@endsection
