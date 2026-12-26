@extends('admin.layouts.app')

@section('title', 'Inventaris Alat')
@section('page-header', true)
@section('page-title', 'Inventaris Alat MATEPALA')
@section('page-subtitle', 'Kelola perlengkapan dan peralatan organisasi')
@section('page-actions')
    <a href="{{ route('admin.inventory.categories') }}"
       class="flex items-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-700 transition-colors border border-slate-700">
        Kelola Kategori
    </a>
    <button @click="$dispatch('open-modal', 'create-equipment')"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Alat
    </button>
@endsection

@section('content')

{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-2 lg:col-span-1">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Total Unit</p>
        <p class="text-3xl font-bold text-white">{{ number_format($stats['total']) }}</p>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-1 lg:col-span-1 border-l-[3px] border-l-emerald-500">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Kondisi Baik</p>
        <p class="text-3xl font-bold text-emerald-400">{{ number_format($stats['good']) }}</p>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-1 lg:col-span-1 border-l-[3px] border-l-amber-500">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Layak Pakai</p>
        <p class="text-3xl font-bold text-amber-400">{{ number_format($stats['fair']) }}</p>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-1 lg:col-span-1 border-l-[3px] border-l-red-500">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Rusak</p>
        <p class="text-3xl font-bold text-red-400">{{ number_format($stats['broken']) }}</p>
    </div>
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 col-span-2 lg:col-span-1 border-l-[3px] border-l-blue-500">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Bisa Dipinjam</p>
        <p class="text-3xl font-bold text-blue-400">{{ number_format($stats['lendable']) }}</p>
    </div>
</div>

{{-- Filters --}}
<div class="mb-6 flex flex-col sm:flex-row gap-3">
    <form method="GET" class="flex flex-1 flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode, atau merk..."
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
        
        <div>
            <select name="category_id" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <select name="condition" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Kondisi</option>
                <option value="good"   @selected(request('condition') === 'good')>Baik</option>
                <option value="fair"   @selected(request('condition') === 'fair')>Layak Pakai</option>
                <option value="broken" @selected(request('condition') === 'broken')>Rusak</option>
            </select>
        </div>
        
        <button type="submit" class="rounded-xl bg-slate-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-600 transition-colors">
            Filter
        </button>
        
        @if (request()->hasAny(['search', 'category_id', 'condition']))
            <a href="{{ route('admin.inventory.index') }}" class="rounded-xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/20 transition-colors">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-800 text-left bg-slate-800/50">
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Kode & Nama Alat</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Jumlah</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Kondisi</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Peminjaman</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($equipments as $equipment)
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="px-5 py-4">
                    <p class="font-bold text-white">{{ $equipment->name }}</p>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="text-xs font-mono text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded">{{ $equipment->code }}</span>
                        @if ($equipment->brand)
                            <span class="text-xs text-slate-400">{{ $equipment->brand }}</span>
                        @endif
                    </div>
                </td>
                <td class="px-5 py-4 text-slate-300">
                    {{ $equipment->category->name ?? '—' }}
                </td>
                <td class="px-5 py-4 font-bold text-white text-lg">
                    {{ $equipment->quantity }}
                </td>
                <td class="px-5 py-4">
                    <span @class([
                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold',
                        'bg-emerald-500/15 text-emerald-400' => $equipment->condition === 'good',
                        'bg-amber-500/15 text-amber-400'     => $equipment->condition === 'fair',
                        'bg-red-500/15 text-red-400'         => $equipment->condition === 'broken',
                    ])>
                        {{ match($equipment->condition) {
                            'good' => 'Baik',
                            'fair' => 'Layak Pakai',
                            'broken' => 'Rusak',
                            default => $equipment->condition
                        } }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    @if ($equipment->is_lendable)
                        <span class="text-xs font-medium text-blue-400 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Bisa Dipinjam</span>
                    @else
                        <span class="text-xs font-medium text-slate-500 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Tidak Boleh</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <button type="button" 
                                @click="$dispatch('open-modal', 'edit-equipment-{{ $equipment->id }}')"
                                class="flex items-center justify-center h-8 w-8 rounded-lg bg-slate-700 text-slate-300 hover:text-white hover:bg-slate-600 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <form method="POST" action="{{ route('admin.inventory.equipment.destroy', $equipment) }}" onsubmit="return confirm('Hapus alat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center justify-center h-8 w-8 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-colors" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>

                    {{-- Edit Modal Component --}}
                    <div x-data="{ open: false }" 
                         @open-modal.window="if ($event.detail === 'edit-equipment-{{ $equipment->id }}') open = true"
                         x-show="open" 
                         class="fixed inset-0 z-50 overflow-y-auto" 
                         x-cloak>
                        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                            <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
                            
                            <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                                <form action="{{ route('admin.inventory.equipment.update', $equipment) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="px-6 py-5 border-b border-slate-800">
                                        <h3 class="text-lg font-bold text-white">Edit Alat</h3>
                                    </div>
                                    <div class="px-6 py-5 space-y-4">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Kode Alat</label>
                                                <input type="text" name="code" required value="{{ $equipment->code }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Kategori</label>
                                                <select name="equipment_category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" @selected($equipment->equipment_category_id == $category->id)>{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama Alat</label>
                                            <input type="text" name="name" required value="{{ $equipment->name }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Merk (Opsional)</label>
                                                <input type="text" name="brand" value="{{ $equipment->brand }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Jumlah</label>
                                                <input type="number" name="quantity" min="1" required value="{{ $equipment->quantity }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Kondisi</label>
                                                <select name="condition" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                                    <option value="good" @selected($equipment->condition === 'good')>Baik</option>
                                                    <option value="fair" @selected($equipment->condition === 'fair')>Layak Pakai</option>
                                                    <option value="broken" @selected($equipment->condition === 'broken')>Rusak</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Tgl Pembelian</label>
                                                <input type="date" name="purchase_date" value="{{ $equipment->purchase_date?->format('Y-m-d') }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                            </div>
                                        </div>
                                        <div class="pt-2">
                                            <label class="flex items-center gap-3">
                                                <input type="checkbox" name="is_lendable" value="1" @checked($equipment->is_lendable) class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500">
                                                <span class="text-sm font-medium text-slate-300">Dapat Dipinjam</span>
                                            </label>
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
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-16 text-center text-slate-500">
                    <p>Alat tidak ditemukan.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($equipments->hasPages())
    <div class="border-t border-slate-800 px-5 py-4">
        {{ $equipments->links() }}
    </div>
    @endif
</div>

{{-- Create Modal Component --}}
<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'create-equipment') open = true"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            <form action="{{ route('admin.inventory.equipment.store') }}" method="POST">
                @csrf
                <div class="px-6 py-5 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Tambah Alat Baru</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Kode Alat</label>
                            <input type="text" name="code" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Kategori</label>
                            <select name="equipment_category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama Alat</label>
                        <input type="text" name="name" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Merk (Opsional)</label>
                            <input type="text" name="brand" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Jumlah</label>
                            <input type="number" name="quantity" min="1" value="1" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Kondisi</label>
                            <select name="condition" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                <option value="good">Baik</option>
                                <option value="fair">Layak Pakai</option>
                                <option value="broken">Rusak</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tgl Pembelian</label>
                            <input type="date" name="purchase_date" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div class="pt-2">
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_lendable" value="1" checked class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500">
                            <span class="text-sm font-medium text-slate-300">Dapat Dipinjam</span>
                        </label>
                    </div>
                </div>
                <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">Simpan Alat</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
