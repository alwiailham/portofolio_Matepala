@extends('admin.layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page-header')
@section('page-title', 'Pengaturan Sistem')
@section('page-subtitle', 'Kelola profil organisasi, kontak, dan periode aktif')
@endsection

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Left Column: General Info (2 cols wide on large screens) --}}
    <div class="xl:col-span-2 space-y-6">
        
        {{-- Profile Form --}}
        <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
            <div class="p-5 border-b border-slate-800">
                <h3 class="font-bold text-white">Profil Organisasi</h3>
                <p class="text-xs text-slate-400 mt-1">Informasi utama yang ditampilkan di halaman publik.</p>
            </div>
            <div class="p-6">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="flex items-start gap-6 mb-6">
                        <div x-data="{ photoName: null, photoPreview: '{{ (isset($profiles['org_logo']) && $profiles['org_logo']->value) ? asset('storage/' . $profiles['org_logo']->value) : '' }}' }" class="shrink-0">
                            <div x-show="photoPreview" class="h-24 w-24 rounded-2xl bg-slate-800 border-2 border-slate-700 overflow-hidden relative group">
                                <img :src="photoPreview" class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer" @click="$refs.photo.click()">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </div>
                            </div>
                            <div x-show="!photoPreview" @click="$refs.photo.click()" class="h-24 w-24 rounded-2xl border-2 border-dashed border-slate-700 bg-slate-800/50 flex flex-col items-center justify-center cursor-pointer hover:border-emerald-500 hover:text-emerald-500 transition-colors text-slate-500">
                                <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[10px] font-medium">Upload Logo</span>
                            </div>
                            <input type="file" name="org_logo" x-ref="photo" class="hidden" accept="image/*"
                                   @change="photoName = $event.target.files[0].name; const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL($event.target.files[0]);">
                        </div>
                        <div class="flex-1 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama Organisasi</label>
                                <input type="text" name="org_name" value="{{ $profiles['org_name']->value ?? 'MATEPALA' }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Tagline</label>
                                    <input type="text" name="org_tagline" value="{{ $profiles['org_tagline']->value ?? '' }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Tahun Berdiri</label>
                                    <input type="text" name="org_established" value="{{ $profiles['org_established']->value ?? '' }}" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Deskripsi Singkat</label>
                        <textarea name="org_description" rows="3" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500">{{ $profiles['org_description']->value ?? '' }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Visi</label>
                        <textarea name="org_vision" rows="2" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500">{{ $profiles['org_vision']->value ?? '' }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Misi (Pisahkan tiap poin dengan Enter)</label>
                        @php
                            $missions = isset($profiles['org_mission']) ? json_decode($profiles['org_mission']->value, true) : [];
                            $missionText = is_array($missions) ? implode("\n", $missions) : '';
                        @endphp
                        <textarea name="org_mission" rows="4" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500">{{ $missionText }}</textarea>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="rounded-xl bg-emerald-500 px-6 py-2.5 text-sm font-bold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- Right Column: Side settings --}}
    <div class="space-y-6">
        
        {{-- Contact Info --}}
        <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-white">Kontak & Sosial Media</h3>
                </div>
                <button @click="$dispatch('open-modal', 'create-contact')" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300">+ Tambah</button>
            </div>
            <div class="divide-y divide-slate-800">
                @forelse($contacts as $contact)
                    <div class="p-4 hover:bg-slate-800/30 transition-colors" x-data="{ editMode: false }">
                        <div x-show="!editMode" class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">{{ $contact->label }} ({{ $contact->type }})</p>
                                <p class="text-sm text-white break-all">{{ $contact->value }}</p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button @click="editMode = true" class="p-1.5 text-slate-500 hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('admin.settings.contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kontak ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-500 hover:text-red-400 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        {{-- Edit Form --}}
                        <form x-cloak x-show="editMode" action="{{ route('admin.settings.contacts.update', $contact) }}" method="POST" class="space-y-3">
                            @csrf @method('PUT')
                            <div class="grid grid-cols-2 gap-3">
                                <select name="type" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-1.5 text-xs text-white">
                                    <option value="email" @selected($contact->type === 'email')>Email</option>
                                    <option value="phone" @selected($contact->type === 'phone')>Telepon/WA</option>
                                    <option value="instagram" @selected($contact->type === 'instagram')>Instagram</option>
                                    <option value="youtube" @selected($contact->type === 'youtube')>YouTube</option>
                                    <option value="address" @selected($contact->type === 'address')>Alamat</option>
                                    <option value="other" @selected($contact->type === 'other')>Lainnya</option>
                                </select>
                                <input type="text" name="label" value="{{ $contact->label }}" placeholder="Label" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-1.5 text-xs text-white">
                            </div>
                            <input type="text" name="value" value="{{ $contact->value }}" placeholder="Nilai / Link" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-1.5 text-xs text-white">
                            <div class="flex justify-end gap-2 pt-1">
                                <button type="button" @click="editMode = false" class="px-3 py-1.5 text-xs font-medium text-slate-400 hover:text-white">Batal</button>
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-500 text-xs font-bold text-white hover:bg-emerald-400">Simpan</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-slate-500">Belum ada kontak.</div>
                @endforelse
            </div>
        </div>

        {{-- Active Period Setting --}}
        <div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-white">Periode Kepengurusan</h3>
                    <p class="text-xs text-slate-400 mt-1">Kelola dan tentukan periode aktif organisasi.</p>
                </div>
                <button type="button" @click="$dispatch('open-modal', 'create-period')" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 transition-colors">
                    + Tambah Periode
                </button>
            </div>
            <div class="p-5">
                <div class="flex flex-col gap-3">
                    @forelse($periods as $period)
                        <div class="p-3.5 rounded-xl border {{ $period->is_active ? 'border-emerald-500 bg-emerald-500/10' : 'border-slate-700 bg-slate-800/80 hover:border-slate-600' }} transition-colors">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <p class="font-semibold {{ $period->is_active ? 'text-emerald-400' : 'text-slate-200' }}">{{ $period->name }}</p>
                                        @if($period->is_active)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 px-2 py-0.5 text-[10px] font-semibold text-emerald-400">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                                Aktif
                                            </span>
                                        @endif
                                        <span class="rounded-full bg-slate-700/60 px-2 py-0.5 text-[10px] text-slate-400">
                                            {{ $period->members_count }} Anggota
                                        </span>
                                    </div>
                                    <p class="text-xs mt-1 {{ $period->is_active ? 'text-emerald-500/80' : 'text-slate-400' }}">
                                        {{ $period->start_date ? $period->start_date->format('d M Y') : '-' }} — {{ $period->end_date ? $period->end_date->format('d M Y') : '-' }}
                                    </p>
                                </div>
                                
                                <div class="flex items-center gap-1.5 shrink-0">
                                    @if(!$period->is_active)
                                        <form action="{{ route('admin.settings.periods.toggle', $period) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-700 hover:bg-emerald-500 text-slate-300 hover:text-white text-xs font-medium transition-colors">
                                                Set Aktif
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button" 
                                            @click="$dispatch('open-modal', { name: 'edit-period', period: { id: {{ $period->id }}, name: '{{ addslashes($period->name) }}', start_date: '{{ $period->start_date?->format('Y-m-d') }}', end_date: '{{ $period->end_date?->format('Y-m-d') }}', is_active: {{ $period->is_active ? 'true' : 'false' }} } })" 
                                            class="p-1.5 text-slate-400 hover:text-white transition-colors"
                                            title="Edit Periode">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>

                                    @if(!$period->is_active && $period->members_count === 0)
                                        <form action="{{ route('admin.settings.periods.destroy', $period) }}" method="POST" class="inline" onsubmit="return confirm('Hapus periode ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-red-400 transition-colors" title="Hapus Periode">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-slate-500">Belum ada periode kepengurusan.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Add Contact Modal --}}
<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'create-contact') open = true"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
            <form action="{{ route('admin.settings.contacts.store') }}" method="POST">
                @csrf
                <div class="px-6 py-5 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Tambah Kontak</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Platform/Tipe</label>
                            <select name="type" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                <option value="email">Email</option>
                                <option value="phone">Telepon/WA</option>
                                <option value="instagram">Instagram</option>
                                <option value="youtube">YouTube</option>
                                <option value="address">Alamat</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Label Tampil</label>
                            <input type="text" name="label" required placeholder="Cth: IG Resmi" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Nilai / Link / Username</label>
                        <input type="text" name="value" required placeholder="Cth: @matepala" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
                <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Period Modal --}}
<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'create-period') open = true"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
            <form action="{{ route('admin.settings.periods.store') }}" method="POST">
                @csrf
                <div class="px-6 py-5 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Tambah Periode Kepengurusan</h3>
                    <p class="text-xs text-slate-400 mt-1">Buat periode baru untuk pencatatan struktur pengurus.</p>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama Periode</label>
                        <input type="text" name="name" required placeholder="Cth: Periode 2026/2027" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Mulai</label>
                            <input type="date" name="start_date" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Selesai</label>
                            <input type="date" name="end_date" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-slate-700 bg-slate-800 text-emerald-500 focus:ring-emerald-500">
                            <span class="text-sm text-slate-300">Langsung jadikan sebagai periode aktif saat ini</span>
                        </label>
                    </div>
                </div>
                <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">Simpan Periode</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Period Modal --}}
<div x-data="{ open: false, period: {} }" 
     @open-modal.window="if ($event.detail.name === 'edit-period') { open = true; period = $event.detail.period; }"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
            <form :action="'{{ url('admin/settings/periods') }}/' + period.id" method="POST">
                @csrf
                @method('PUT')
                <div class="px-6 py-5 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Edit Periode Kepengurusan</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Nama Periode</label>
                        <input type="text" name="name" :value="period.name" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Mulai</label>
                            <input type="date" name="start_date" :value="period.start_date" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Selesai</label>
                            <input type="date" name="end_date" :value="period.end_date" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" :checked="period.is_active" class="h-4 w-4 rounded border-slate-700 bg-slate-800 text-emerald-500 focus:ring-emerald-500">
                            <span class="text-sm text-slate-300">Set sebagai periode aktif saat ini</span>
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

@endsection
