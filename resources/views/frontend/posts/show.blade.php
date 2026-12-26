@extends('frontend.layouts.app')

@section('title', $post->title . ' - MATEPALA')
@section('meta_description', Str::limit(strip_tags($post->excerpt ?: $post->content), 160))
@if($post->featured_image)
    @section('meta_image', asset('storage/' . $post->featured_image))
@endif

@section('content')

{{-- Post Header --}}
<section class="pt-24 pb-12 lg:pt-32 lg:pb-16 bg-slate-900 border-b border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        @if($post->category)
            <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}" class="inline-block px-4 py-1.5 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-bold mb-6 hover:bg-emerald-500/20 transition-colors">
                {{ $post->category->name }}
            </a>
        @endif
        
        <h1 class="font-heading text-3xl md:text-5xl font-bold text-white mb-8 leading-tight">
            {{ $post->title }}
        </h1>
        
        <div class="flex flex-wrap items-center justify-center gap-6 text-sm font-medium text-slate-400">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-xs font-bold text-white border border-slate-700">
                    {{ substr($post->author->name ?? 'A', 0, 1) }}
                </div>
                <span class="text-slate-300">{{ $post->author->name ?? 'Admin MATEPALA' }}</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <time datetime="{{ $post->published_at }}">{{ $post->published_at->format('d F Y') }}</time>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span>{{ $post->views }} Tayangan</span>
            </div>
        </div>
    </div>
</section>

{{-- Post Content --}}
<section class="py-12 lg:py-20 bg-slate-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($post->featured_image)
            <div class="rounded-3xl overflow-hidden mb-12 border border-slate-800 shadow-2xl">
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-auto aspect-video object-cover">
            </div>
        @endif

        <article class="prose prose-invert prose-emerald lg:prose-lg max-w-none text-slate-300">
            {!! $post->content !!}
        </article>

        {{-- Tags --}}
        @if($post->tags->count() > 0)
            <div class="mt-12 pt-8 border-t border-slate-800 flex flex-wrap items-center gap-3">
                <span class="text-sm font-bold text-white uppercase tracking-wider mr-2">Tags:</span>
                @foreach($post->tags as $tag)
                    <a href="{{ route('posts.index', ['tag' => $tag->slug]) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-sm font-medium text-slate-400 hover:text-emerald-400 hover:border-emerald-500/50 transition-colors">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Share Buttons --}}
        <div class="mt-8 flex items-center gap-4">
            <span class="text-sm font-bold text-white uppercase tracking-wider">Bagikan:</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z"/></svg>
            </a>
            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($post->title) }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-400 hover:bg-sky-500 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.954 4.569c-.885.389-1.83.654-2.825.775 1.014-.611 1.794-1.574 2.163-2.723-.951.555-2.005.959-3.127 1.184-.896-.959-2.173-1.559-3.591-1.559-2.717 0-4.92 2.203-4.92 4.917 0 .39.045.765.127 1.124C7.691 8.094 4.066 6.13 1.64 3.161c-.427.722-.666 1.561-.666 2.475 0 1.71.87 3.213 2.188 4.096-.807-.026-1.566-.248-2.228-.616v.061c0 2.385 1.693 4.374 3.946 4.827-.413.111-.849.171-1.296.171-.314 0-.615-.03-.916-.086.631 1.953 2.445 3.377 4.604 3.417-1.68 1.319-3.809 2.105-6.102 2.105-.39 0-.779-.023-1.17-.067 2.189 1.394 4.768 2.209 7.557 2.209 9.054 0 13.999-7.496 13.999-13.986 0-.209 0-.42-.015-.63.961-.689 1.8-1.56 2.46-2.548l-.047-.02z"/></svg>
            </a>
            <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . request()->fullUrl()) }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-400 hover:bg-green-500 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.005-5.074 4.138-9.206 9.214-9.206 5.083 0 9.213 4.134 9.213 9.206 0 5.074-4.136 9.206-9.213 9.206.002-.001.002-.001-.002-.001z"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- Related Posts --}}
@if($relatedPosts->isNotEmpty())
<section class="py-16 bg-slate-900 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="font-heading text-2xl font-bold text-white mb-8">Artikel Terkait</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $related)
                <article class="group bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden hover:border-emerald-500/50 transition-all duration-300">
                    <a href="{{ route('posts.show', $related->slug) }}" class="block relative aspect-video overflow-hidden">
                        @if($related->featured_image)
                            <img src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-slate-800 flex items-center justify-center">
                                <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </a>
                    <div class="p-5">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                            <time datetime="{{ $related->published_at }}">{{ $related->published_at->format('d M Y') }}</time>
                        </div>
                        <h4 class="font-heading text-lg font-bold text-white mb-2 group-hover:text-emerald-400 transition-colors line-clamp-2">
                            <a href="{{ route('posts.show', $related->slug) }}">{{ $related->title }}</a>
                        </h4>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
