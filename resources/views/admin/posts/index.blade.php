@extends('admin.layouts.app')

@section('title', 'Blog & Berita')
@section('page-header', true)
@section('page-title', 'Blog & Berita')
@section('page-subtitle', 'Kelola artikel, berita, dan pengumuman organisasi')
@section('page-actions')
    <a href="{{ route('admin.posts.create') }}"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Postingan Baru
    </a>
@endsection

@section('content')

{{-- Filters --}}
<div class="mb-6 flex flex-col sm:flex-row gap-3">
    <form method="GET" class="flex flex-1 flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul..."
               class="flex-1 min-w-[200px] rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
        <select name="status" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Status</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft"     @selected(request('status') === 'draft')>Draft</option>
            <option value="archived"  @selected(request('status') === 'archived')>Archived</option>
        </select>
        <select name="type" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Tipe</option>
            <option value="blog"         @selected(request('type') === 'blog')>Blog</option>
            <option value="news"         @selected(request('type') === 'news')>Berita</option>
            <option value="announcement" @selected(request('type') === 'announcement')>Pengumuman</option>
        </select>
        <button type="submit" class="rounded-xl bg-slate-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-600 transition-colors">
            Filter
        </button>
        @if (request()->hasAny(['search', 'status', 'type']))
            <a href="{{ route('admin.posts.index') }}" class="rounded-xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/20 transition-colors">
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
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Judul</th>
                <th class="hidden md:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori</th>
                <th class="hidden lg:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Tipe</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                <th class="hidden lg:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($posts as $post)
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 shrink-0 rounded-lg overflow-hidden bg-slate-800">
                            @if ($post->thumbnail)
                                <img src="{{ asset('storage/' . $post->thumbnail) }}" class="h-full w-full object-cover" alt="">
                            @else
                                <div class="h-full w-full flex items-center justify-center text-slate-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-white truncate max-w-xs">{{ $post->title }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $post->user->name ?? '—' }}</p>
                        </div>
                    </div>
                </td>
                <td class="hidden md:table-cell px-5 py-4 text-slate-300">
                    {{ $post->category->name ?? '—' }}
                </td>
                <td class="hidden lg:table-cell px-5 py-4">
                    <span class="rounded-full bg-slate-700 px-2.5 py-1 text-xs font-medium text-slate-300 capitalize">{{ $post->type }}</span>
                </td>
                <td class="px-5 py-4">
                    <span @class([
                        'rounded-full px-2.5 py-1 text-xs font-semibold',
                        'bg-emerald-500/15 text-emerald-400' => $post->status === 'published',
                        'bg-amber-500/15 text-amber-400'     => $post->status === 'draft',
                        'bg-slate-500/15 text-slate-400'     => $post->status === 'archived',
                    ])>
                        {{ ucfirst($post->status) }}
                    </span>
                </td>
                <td class="hidden lg:table-cell px-5 py-4 text-slate-400 text-sm">
                    {{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }}
                </td>
                <td class="px-5 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.posts.edit', $post) }}"
                           class="flex items-center justify-center h-8 w-8 rounded-lg bg-slate-700 text-slate-300 hover:text-white hover:bg-slate-600 transition-colors" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                              onsubmit="return confirm('Yakin ingin menghapus postingan ini?')">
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
                <td colspan="6" class="py-16 text-center text-slate-500">
                    <svg class="mx-auto w-12 h-12 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p>Belum ada postingan</p>
                    <a href="{{ route('admin.posts.create') }}" class="inline-block mt-3 text-sm text-emerald-400 hover:text-emerald-300">+ Buat postingan baru</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($posts->hasPages())
    <div class="border-t border-slate-800 px-5 py-4">
        {{ $posts->links() }}
    </div>
    @endif
</div>
@endsection
