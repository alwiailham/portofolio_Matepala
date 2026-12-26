@extends('admin.layouts.app')

@section('title', 'Edit Kegiatan')
@section('page-header')
@section('page-title', 'Edit Kegiatan')
@section('page-subtitle', 'Perbarui detail informasi kegiatan')
@endsection

@section('content')
<form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <div class="space-y-4">
                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-300 mb-1.5">Nama/Judul Kegiatan</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $activity->title) }}" required
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-300 mb-1.5">Deskripsi Singkat</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('description', $activity->description) }}</textarea>
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-medium text-slate-300 mb-1.5">Detail Lengkap Kegiatan</label>
                        <textarea name="content" id="content" rows="15" required
                                  class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('content', $activity->content) }}</textarea>
                        <p class="text-xs text-slate-500 mt-2">Jelaskan secara detail mengenai jadwal, rundown, perlengkapan, dll. Mendukung Markdown.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Informasi Pelaksanaan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="location" class="block text-sm font-medium text-slate-300 mb-1.5">Lokasi</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $activity->location) }}" required placeholder="Contoh: Gunung Ciremai, Jawa Barat"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="activity_date" class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Mulai</label>
                        <input type="date" name="activity_date" id="activity_date" value="{{ old('activity_date', $activity->activity_date->format('Y-m-d')) }}" required
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="activity_date_end" class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Selesai (Opsional)</label>
                        <input type="date" name="activity_date_end" id="activity_date_end" value="{{ old('activity_date_end', $activity->activity_date_end?->format('Y-m-d')) }}"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="participant_count" class="block text-sm font-medium text-slate-300 mb-1.5">Jumlah Peserta (Opsional)</label>
                        <input type="number" min="0" name="participant_count" id="participant_count" value="{{ old('participant_count', $activity->participant_count) }}"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Sidebar Settings --}}
        <div class="space-y-6">
            {{-- Publish Card --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Pengaturan</h3>
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-300 mb-1.5">Status Kegiatan</label>
                        <select name="status" id="status" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="upcoming" @selected(old('status', $activity->status) === 'upcoming')>Akan Datang</option>
                            <option value="ongoing" @selected(old('status', $activity->status) === 'ongoing')>Sedang Berjalan</option>
                            <option value="completed" @selected(old('status', $activity->status) === 'completed')>Selesai</option>
                            <option value="cancelled" @selected(old('status', $activity->status) === 'cancelled')>Dibatalkan</option>
                        </select>
                    </div>
                    <div>
                        <label for="division_id" class="block text-sm font-medium text-slate-300 mb-1.5">Penyelenggara (Divisi)</label>
                        <select name="division_id" id="division_id" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">Umum (Semua Anggota)</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected(old('division_id', $activity->division_id) == $division->id)>{{ $division->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-3 mt-2">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $activity->is_featured))
                               class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500">
                        <label for="is_featured" class="text-sm text-slate-300 cursor-pointer">Tampilkan di Halaman Utama (Featured)</label>
                    </div>
                    <hr class="border-slate-800 my-2">
                    <button type="submit" class="w-full rounded-xl bg-emerald-500 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
                        Perbarui Kegiatan
                    </button>
                    <a href="{{ route('admin.activities.index') }}" class="block w-full text-center rounded-xl bg-slate-800 px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-slate-700 transition-colors">
                        Batal
                    </a>
                </div>
            </div>

            {{-- Thumbnail Card --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Poster / Banner Kegiatan</h3>
                <div x-data="{
                        photoName: null,
                        photoPreview: '{{ $activity->thumbnail ? asset('storage/' . $activity->thumbnail) : '' }}'
                     }" class="space-y-4">

                    {{-- Photo Preview --}}
                    <div x-show="photoPreview" class="relative rounded-xl overflow-hidden aspect-video bg-slate-800">
                        <img :src="photoPreview" class="h-full w-full object-cover">
                        <button type="button" @click="photoPreview = null; $refs.photo.value = ''"
                                class="absolute top-2 right-2 p-1.5 rounded-lg bg-red-500/80 text-white hover:bg-red-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Upload Placeholder --}}
                    <div x-show="!photoPreview"
                         @click="$refs.photo.click()"
                         class="group relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-700 bg-slate-800/30 py-8 px-4 cursor-pointer hover:border-emerald-500/50 hover:bg-slate-800/50 transition-all">
                        <svg class="w-8 h-8 text-slate-500 group-hover:text-emerald-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs font-medium text-slate-400 group-hover:text-slate-300 text-center">Pilih foto poster/banner baru<br><span class="text-[10px] text-slate-500">Max: 2MB (JPG, PNG)</span></p>
                    </div>

                    <input type="file" name="thumbnail" x-ref="photo" class="hidden"
                           @change="
                                photoName = $event.target.files[0].name;
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    photoPreview = e.target.result;
                                };
                                reader.readAsDataURL($event.target.files[0]);
                           ">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
