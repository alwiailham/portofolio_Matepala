@extends('admin.layouts.app')

@section('title', 'Edit Postingan')
@section('page-header')
@section('page-title', 'Edit Postingan')
@section('page-subtitle', 'Perbarui konten artikel atau berita')
@endsection

@section('content')
<form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <div class="space-y-4">
                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-300 mb-1.5">Judul Postingan</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label for="excerpt" class="block text-sm font-medium text-slate-300 mb-1.5">Ringkasan (Excerpt)</label>
                        <textarea name="excerpt" id="excerpt" rows="3"
                                  class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('excerpt', $post->excerpt) }}</textarea>
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-medium text-slate-300 mb-1.5">Konten Utama</label>
                        <textarea name="content" id="content" rows="15" required
                                  class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('content', $post->content) }}</textarea>
                        <p class="text-xs text-slate-500 mt-2">Gunakan Markdown atau HTML dasar untuk memformat teks.</p>
                    </div>
                </div>
            </div>

            {{-- SEO Metadata --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Pengaturan SEO (Opsional)</h3>
                <div class="space-y-4">
                    <div>
                        <label for="meta_title" class="block text-sm font-medium text-slate-300 mb-1.5">Meta Title</label>
                        <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $post->meta_title) }}"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="meta_description" class="block text-sm font-medium text-slate-300 mb-1.5">Meta Description</label>
                        <textarea name="meta_description" id="meta_description" rows="2"
                                  class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('meta_description', $post->meta_description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Sidebar Settings --}}
        <div class="space-y-6">
            {{-- Publish Card --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Publikasi</h3>
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-300 mb-1.5">Status</label>
                        <select name="status" id="status" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
                            <option value="archived" @selected(old('status', $post->status) === 'archived')>Archived</option>
                        </select>
                    </div>
                    <div>
                        <label for="type" class="block text-sm font-medium text-slate-300 mb-1.5">Tipe Konten</label>
                        <select name="type" id="type" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="blog" @selected(old('type', $post->type) === 'blog')>Blog</option>
                            <option value="news" @selected(old('type', $post->type) === 'news')>Berita</option>
                            <option value="announcement" @selected(old('type', $post->type) === 'announcement')>Pengumuman</option>
                        </select>
                    </div>
                    <div>
                        <label for="published_at" class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Publikasi</label>
                        <input type="datetime-local" name="published_at" id="published_at"
                               value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i') ?? $post->created_at->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <hr class="border-slate-800 my-2">
                    <button type="submit" class="w-full rounded-xl bg-emerald-500 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
                        Perbarui Postingan
                    </button>
                    <a href="{{ route('admin.posts.index') }}" class="block w-full text-center rounded-xl bg-slate-800 px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-slate-700 transition-colors">
                        Batal
                    </a>
                </div>
            </div>

            {{-- Category & Tags Card --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Kategori & Tag</h3>
                <div class="space-y-4">
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-300 mb-1.5">Kategori</label>
                        <select name="category_id" id="category_id" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Tag</label>
                        <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto p-2 border border-slate-700 rounded-xl bg-slate-800/50">
                            @php
                                $postTagIds = $post->tags->pluck('id')->toArray();
                                $oldTags = old('tags', $postTagIds);
                            @endphp
                            @foreach ($tags as $tag)
                                <label class="flex items-center gap-2 text-xs text-slate-400 cursor-pointer hover:text-white">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(is_array($oldTags) && in_array($tag->id, $oldTags))
                                           class="rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500">
                                    {{ $tag->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Thumbnail Card --}}
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Thumbnail</h3>
                <div x-data="{
                        photoName: null,
                        photoPreview: '{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : '' }}'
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
                        <p class="text-xs font-medium text-slate-400 group-hover:text-slate-300 text-center">Pilih foto thumbnail baru<br><span class="text-[10px] text-slate-500">Max: 2MB (JPG, PNG)</span></p>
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
