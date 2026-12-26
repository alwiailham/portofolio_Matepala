@extends('frontend.layouts.app')

@section('title', 'Berita & Artikel MATEPALA')

@section('content')

{{-- Header --}}
<section class="pt-24 pb-12 lg:pt-32 lg:pb-16 bg-slate-900 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-6">Berita & Artikel</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Kumpulan berita terbaru, cerita perjalanan, dan artikel informatif dari MATEPALA.
        </p>
    </div>
</section>

<section class="py-12 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col lg:flex-row gap-8">
            
            {{-- Main Content: Posts Grid --}}
            <div class="lg:w-3/4">
                
                {{-- Search & Filter Mobile (Visible only on small screens) --}}
                <div class="lg:hidden mb-8 space-y-4">
                    <form action="{{ route('posts.index') }}" method="GET" class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel..." 
                               class="w-full rounded-2xl border border-slate-800 bg-slate-900 pl-12 pr-4 py-3 text-white focus:ring-2 focus:ring-emerald-500">
                        <svg class="w-5 h-5 text-slate-500 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </form>
                    
                    <div class="flex overflow-x-auto gap-2 pb-2 scrollbar-hide">
                        <a href="{{ route('posts.index') }}" class="shrink-0 px-4 py-2 rounded-full text-sm font-medium {{ !request('category') ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">Semua</a>
                        @foreach($categories as $category)
                            <a href="{{ route('posts.index', ['category' => $category->slug]) }}" 
                               class="shrink-0 px-4 py-2 rounded-full text-sm font-medium {{ request('category') == $category->slug ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @if(request()->hasAny(['search', 'category', 'tag']))
                    <div class="mb-6 flex items-center justify-between bg-slate-900/50 border border-slate-800 rounded-xl p-4">
                        <p class="text-slate-300 text-sm">
                            Menampilkan hasil untuk 
                            @if(request('search')) pencarian "<strong class="text-white">{{ request('search') }}</strong>" @endif
                            @if(request('category')) kategori "<strong class="text-white">{{ $categories->where('slug', request('category'))->first()->name ?? request('category') }}</strong>" @endif
                            @if(request('tag')) tag "<strong class="text-white">{{ request('tag') }}</strong>" @endif
                        </p>
                        <a href="{{ route('posts.index') }}" class="text-xs text-red-400 hover:text-red-300 font-medium bg-red-500/10 px-3 py-1.5 rounded-lg transition-colors">Reset Filter</a>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($posts as $post)
                        <article class="group bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden hover:border-emerald-500/50 transition-all duration-300 flex flex-col">
                            <a href="{{ route('posts.show', $post->slug) }}" class="block relative aspect-video overflow-hidden">
                                @if($post->featured_image)
                                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-slate-800 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                                @if($post->category)
                                    <div class="absolute top-4 left-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-emerald-500 text-white shadow-lg">
                                            {{ $post->category->name }}
                                        </span>
                                    </div>
                                @endif
                            </a>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex items-center gap-3 text-xs font-medium text-slate-400 mb-3">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $post->published_at->format('d M Y') }}
                                    </span>
                                    <span>&bull;</span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        {{ $post->views }} tayangan
                                    </span>
                                </div>
                                <h2 class="font-heading text-xl font-bold text-white mb-3 group-hover:text-emerald-400 transition-colors line-clamp-2">
                                    <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                               </h2>
                               <p class="text-slate-400 text-sm line-clamp-3 mb-5 flex-1">{{ $post->excerpt }}</p>
                               
                               <div class="flex items-center justify-between mt-auto pt-4 border-t border-slate-800">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-[10px] font-bold text-white">
                                            {{ substr($post->author->name ?? 'A', 0, 1) }}
                                        </div>
                                        <span class="text-xs text-slate-300">{{ $post->author->name ?? 'Admin' }}</span>
                                    </div>
                                    <a href="{{ route('posts.show', $post->slug) }}" class="text-sm font-bold text-emerald-400 hover:text-emerald-300 transition-colors">Baca &rarr;</a>
                               </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-16 text-center border border-dashed border-slate-800 rounded-3xl bg-slate-900/50">
                            <svg class="w-16 h-16 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            <h3 class="text-xl font-bold text-white mb-2">Belum ada artikel</h3>
                            <p class="text-slate-400">Silakan kembali lagi nanti untuk membaca berita terbaru kami.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($posts->hasPages())
                    <div class="mt-12">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>

            {{-- Sidebar (Desktop) --}}
            <aside class="hidden lg:block lg:w-1/4 space-y-8">
                
                {{-- Search --}}
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6">
                    <h3 class="font-heading font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Pencarian
                    </h3>
                    <form action="{{ route('posts.index') }}" method="GET">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." 
                               class="w-full rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </form>
                </div>

                {{-- Categories --}}
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6">
                    <h3 class="font-heading font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Kategori
                    </h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('posts.index') }}" class="flex items-center justify-between text-sm py-2 group">
                                <span class="{{ !request('category') ? 'text-emerald-400 font-bold' : 'text-slate-400 group-hover:text-emerald-400' }} transition-colors">Semua Kategori</span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('posts.index', ['category' => $category->slug]) }}" class="flex items-center justify-between text-sm py-2 group">
                                <span class="{{ request('category') == $category->slug ? 'text-emerald-400 font-bold' : 'text-slate-400 group-hover:text-emerald-400' }} transition-colors">
                                    {{ $category->name }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-slate-800 text-[10px] font-bold text-slate-300">{{ $category->posts_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Tags --}}
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6">
                    <h3 class="font-heading font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Tag Populer
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($tags as $tag)
                            <a href="{{ route('posts.index', ['tag' => $tag->slug]) }}" 
                               class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ request('tag') == $tag->slug ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white' }}">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

            </aside>
            
        </div>
    </div>
</section>

@endsection
