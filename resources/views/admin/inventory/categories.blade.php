@extends('admin.layouts.app')

@section('title', 'Kategori Alat')
@section('page-header', true)
@section('page-title', 'Kategori Alat')
@section('page-subtitle', 'Kelola pengelompokan jenis peralatan')
@section('page-actions')
    <a href="{{ route('admin.inventory.index') }}"
       class="flex items-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-700 transition-colors border border-slate-700">
        Kembali ke Inventaris
    </a>
    <button @click="$dispatch('open-modal', 'create-category')"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Kategori
    </button>
@endsection

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @forelse ($categories as $category)
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 flex flex-col items-center text-center hover:border-emerald-500/50 transition-colors">
            <div class="h-12 w-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <h3 class="font-bold text-white mb-1">{{ $category->name }}</h3>
            <p class="text-sm text-slate-400">{{ $category->equipments_count }} Alat</p>
        </div>
    @empty
        <div class="col-span-full py-16 text-center text-slate-500 border border-dashed border-slate-700 rounded-2xl">
            <p>Belum ada kategori alat.</p>
        </div>
    @endforelse
</div>

{{-- Create Modal --}}
<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'create-category') open = true"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
            <form action="{{ route('admin.inventory.categories.store') }}" method="POST">
                @csrf
                <div class="px-6 py-5 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Tambah Kategori Alat</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama Kategori</label>
                        <input type="text" name="name" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
                <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
