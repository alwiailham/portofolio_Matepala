@extends('admin.layouts.app')

@section('title', 'Galeri Foto')
@section('page-header', true)
@section('page-title', 'Galeri Foto')
@section('page-subtitle', 'Kelola dokumentasi foto kegiatan dan divisi')
@section('page-actions')
    <button @click="$dispatch('open-modal', 'upload-photo')"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
        </svg>
        Unggah Foto
    </button>
@endsection

@section('content')

{{-- Filters --}}
<div class="mb-6 flex flex-col sm:flex-row gap-3">
    <form method="GET" class="flex flex-1 flex-wrap gap-3">
        <select name="activity_id" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Kegiatan</option>
            @foreach($activities as $activity)
                <option value="{{ $activity->id }}" @selected(request('activity_id') == $activity->id)>{{ $activity->title }}</option>
            @endforeach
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
        
        @if (request()->hasAny(['activity_id', 'division_id']))
            <a href="{{ route('admin.gallery.index') }}" class="rounded-xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/20 transition-colors">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- Grid --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @forelse ($galleries as $gallery)
        <div class="group relative rounded-2xl overflow-hidden bg-slate-800 aspect-square border border-slate-700">
            <img src="{{ asset('storage/' . $gallery->file_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
            
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                @if($gallery->title)
                    <p class="text-white font-medium text-sm truncate mb-1">{{ $gallery->title }}</p>
                @endif
                
                <div class="flex flex-wrap gap-1 mb-3">
                    @if($gallery->activity)
                        <span class="text-[10px] bg-emerald-500/20 text-emerald-300 px-2 py-0.5 rounded-full border border-emerald-500/30 truncate max-w-[120px]">
                            {{ $gallery->activity->title }}
                        </span>
                    @endif
                    @if($gallery->division)
                        <span class="text-[10px] bg-blue-500/20 text-blue-300 px-2 py-0.5 rounded-full border border-blue-500/30 truncate max-w-[100px]">
                            {{ $gallery->division->name }}
                        </span>
                    @endif
                </div>

                <div class="flex justify-end mt-auto">
                    <form action="{{ route('admin.gallery.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 bg-red-500/80 hover:bg-red-500 text-white rounded-lg transition-colors shadow-lg backdrop-blur-sm" title="Hapus Foto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            
            @if($gallery->is_featured)
                <div class="absolute top-2 right-2 bg-amber-500 text-white p-1 rounded-full shadow-lg">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
            @endif
        </div>
    @empty
        <div class="col-span-full py-16 text-center text-slate-500 border border-dashed border-slate-700 rounded-2xl bg-slate-800/50">
            <svg class="mx-auto w-12 h-12 text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p>Belum ada foto di galeri.</p>
        </div>
    @endforelse
</div>

@if ($galleries->hasPages())
<div class="mt-6 border-t border-slate-800 pt-4">
    {{ $galleries->links() }}
</div>
@endif

{{-- Upload Modal --}}
<div x-data="{ open: false, imagePreview: null }" 
     @open-modal.window="if ($event.detail === 'upload-photo') open = true"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="px-6 py-5 border-b border-slate-800">
                    <h3 class="text-lg font-bold text-white">Unggah Foto Galeri</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    
                    {{-- Image Upload --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Pilih Foto <span class="text-red-500">*</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-700 border-dashed rounded-xl hover:border-emerald-500/50 transition-colors relative overflow-hidden group">
                            <div class="space-y-1 text-center relative z-10" x-show="!imagePreview">
                                <svg class="mx-auto h-12 w-12 text-slate-500" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-slate-400 justify-center">
                                    <label for="image-upload" class="relative cursor-pointer rounded-md font-medium text-emerald-400 hover:text-emerald-300 focus-within:outline-none">
                                        <span>Upload file</span>
                                        <input id="image-upload" name="image" type="file" class="sr-only" required accept="image/*" @change="const file = $event.target.files[0]; if(file) { const reader = new FileReader(); reader.onload = (e) => imagePreview = e.target.result; reader.readAsDataURL(file); }">
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-slate-500">PNG, JPG up to 5MB</p>
                            </div>
                            
                            <template x-if="imagePreview">
                                <div class="absolute inset-0 z-0">
                                    <img :src="imagePreview" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <label for="image-upload" class="cursor-pointer px-4 py-2 bg-slate-800/80 text-white rounded-lg backdrop-blur-sm text-sm font-medium hover:bg-slate-700">
                                            Ganti Foto
                                        </label>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Judul / Keterangan (Opsional)</label>
                        <input type="text" name="title" placeholder="Cth: Dokumentasi Pendakian Gunung Agung" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Terkait Kegiatan</label>
                            <select name="activity_id" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                <option value="">- Pilih Kegiatan -</option>
                                @foreach($activities as $activity)
                                    <option value="{{ $activity->id }}">{{ $activity->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Terkait Divisi</label>
                            <select name="division_id" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                <option value="">- Pilih Divisi -</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_featured" value="1" class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500">
                            <span class="text-sm font-medium text-slate-300">Jadikan Sorotan (Featured)</span>
                        </label>
                    </div>

                </div>
                <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="open = false; imagePreview = null" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">Unggah Foto</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
