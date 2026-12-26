@extends('admin.layouts.app')

@section('title', 'Edit Anggota')
@section('page-header')
@section('page-title', 'Edit Anggota')
@section('page-subtitle', 'Perbarui data anggota kepengurusan MATEPALA')
@endsection

@section('content')
<form action="{{ route('admin.members.update', $member) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Informasi Dasar</h3>
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $member->name) }}" required
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-slate-300 mb-1.5">NIM / NPA (Opsional)</label>
                            <input type="text" name="student_id" id="student_id" value="{{ old('student_id', $member->student_id) }}" placeholder="Nomor Induk / NPA"
                                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-slate-300 mb-1.5">Urutan Tampil (Opsional)</label>
                            <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', $member->sort_order) }}"
                                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <p class="text-xs text-slate-500 mt-1">Angka lebih kecil tampil lebih dulu.</p>
                        </div>
                    </div>

                    <div>
                        <label for="bio" class="block text-sm font-medium text-slate-300 mb-1.5">Bio / Keterangan (Opsional)</label>
                        <textarea name="bio" id="bio" rows="3"
                                  class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('bio', $member->bio) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Penempatan & Jabatan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="position" class="block text-sm font-medium text-slate-300 mb-1.5">Jabatan Lengkap</label>
                        <input type="text" name="position" id="position" value="{{ old('position', $member->position) }}" required placeholder="Contoh: Ketua Umum, Anggota Divisi..."
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="position_level" class="block text-sm font-medium text-slate-300 mb-1.5">Level Posisi</label>
                        <select name="position_level" id="position_level" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">Pilih Level Posisi</option>
                            <option value="inti" @selected(old('position_level', $member->position_level) === 'inti')>Pengurus Inti (Ketua, Sekum, Bendum)</option>
                            <option value="divisi" @selected(old('position_level', $member->position_level) === 'divisi')>Anggota Divisi</option>
                        </select>
                    </div>
                    <div>
                        <label for="division_id" class="block text-sm font-medium text-slate-300 mb-1.5">Divisi</label>
                        <select name="division_id" id="division_id" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">Tanpa Divisi (Pengurus Inti)</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected(old('division_id', $member->division_id) == $division->id)>{{ $division->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="period_id" class="block text-sm font-medium text-slate-300 mb-1.5">Periode Kepengurusan</label>
                        <select name="period_id" id="period_id" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            @foreach ($periods as $period)
                                <option value="{{ $period->id }}" @selected(old('period_id', $member->period_id) == $period->id)>{{ $period->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Sidebar Settings --}}
        <div class="space-y-6">
            {{-- Status & Publish --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Pengaturan</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $member->is_active))
                               class="w-5 h-5 rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500">
                        <div>
                            <label for="is_active" class="text-sm font-medium text-slate-300 cursor-pointer block">Status Aktif</label>
                            <span class="text-xs text-slate-500">Tampilkan anggota ini di struktur kepengurusan.</span>
                        </div>
                    </div>
                    <hr class="border-slate-800 my-2">
                    <button type="submit" class="w-full rounded-xl bg-emerald-500 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
                        Perbarui Anggota
                    </button>
                    <a href="{{ route('admin.members.index') }}" class="block w-full text-center rounded-xl bg-slate-800 px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-slate-700 transition-colors">
                        Batal
                    </a>
                </div>
            </div>

            {{-- Photo Card --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Foto Profil</h3>
                <div x-data="{
                        photoName: null,
                        photoPreview: '{{ $member->photo ? asset('storage/' . $member->photo) : '' }}'
                     }" class="space-y-4">

                    {{-- Photo Preview --}}
                    <div x-show="photoPreview" class="relative rounded-full overflow-hidden aspect-square bg-slate-800 w-48 mx-auto border-4 border-slate-700">
                        <img :src="photoPreview" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-black/50 opacity-0 hover:opacity-100 transition-opacity flex items-center justify-center">
                            <button type="button" @click="photoPreview = null; $refs.photo.value = ''"
                                    class="p-2 rounded-full bg-red-500 text-white hover:bg-red-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Upload Placeholder --}}
                    <div x-show="!photoPreview"
                         @click="$refs.photo.click()"
                         class="group relative flex flex-col items-center justify-center rounded-full aspect-square w-48 mx-auto border-2 border-dashed border-slate-700 bg-slate-800/30 cursor-pointer hover:border-emerald-500/50 hover:bg-slate-800/50 transition-all">
                        <svg class="w-8 h-8 text-slate-500 group-hover:text-emerald-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <p class="text-xs font-medium text-slate-400 group-hover:text-slate-300 text-center">Pilih Foto Baru<br><span class="text-[10px] text-slate-500">Max 2MB (Square)</span></p>
                    </div>

                    <input type="file" name="photo" x-ref="photo" class="hidden" accept="image/*"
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
