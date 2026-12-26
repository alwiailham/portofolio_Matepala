@extends('frontend.layouts.app')

@section('title', 'Galeri Kegiatan MATEPALA')

@section('content')

{{-- Header --}}
<section class="pt-24 pb-12 lg:pt-32 lg:pb-16 bg-slate-900 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-6">Galeri Kegiatan</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Dokumentasi perjalanan, petualangan, dan momen-momen berharga MATEPALA di alam bebas.
        </p>
    </div>
</section>

<section class="py-12 bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Filters Mobile --}}
        <div class="mb-10 lg:hidden">
            <div class="flex overflow-x-auto gap-2 pb-2 scrollbar-hide">
                <a href="{{ route('gallery.index') }}" class="shrink-0 px-4 py-2 rounded-full text-sm font-medium {{ !request('activity_id') ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">Semua Foto</a>
                @foreach($activities as $activity)
                    <a href="{{ route('gallery.index', ['activity_id' => $activity->id]) }}" 
                       class="shrink-0 px-4 py-2 rounded-full text-sm font-medium {{ request('activity_id') == $activity->id ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">
                        {{ $activity->title }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            
            {{-- Sidebar Filter Desktop --}}
            <aside class="hidden lg:block lg:w-1/4">
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sticky top-24">
                    <h3 class="font-heading font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filter Kegiatan
                    </h3>
                    <ul class="space-y-2 max-h-[60vh] overflow-y-auto pr-2 custom-scrollbar">
                        <li>
                            <a href="{{ route('gallery.index') }}" class="flex items-center text-sm py-2 group">
                                <span class="{{ !request('activity_id') ? 'text-emerald-400 font-bold' : 'text-slate-400 group-hover:text-emerald-400' }} transition-colors">Semua Foto</span>
                            </a>
                        </li>
                        @foreach($activities as $activity)
                        <li>
                            <a href="{{ route('gallery.index', ['activity_id' => $activity->id]) }}" class="flex items-center text-sm py-2 group">
                                <span class="{{ request('activity_id') == $activity->id ? 'text-emerald-400 font-bold' : 'text-slate-400 group-hover:text-emerald-400' }} transition-colors line-clamp-2">
                                    {{ $activity->title }}
                                </span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            {{-- Main Gallery Grid --}}
            <div class="lg:w-3/4">
                
                {{-- Alpine Modal for Lightbox --}}
                <div x-data="{ 
                        lightboxOpen: false, 
                        currentImage: '', 
                        currentCaption: '',
                        openLightbox(image, caption) {
                            this.currentImage = image;
                            this.currentCaption = caption;
                            this.lightboxOpen = true;
                            document.body.classList.add('overflow-hidden');
                        },
                        closeLightbox() {
                            this.lightboxOpen = false;
                            setTimeout(() => { this.currentImage = ''; }, 300);
                            document.body.classList.remove('overflow-hidden');
                        }
                     }"
                     @keydown.escape.window="closeLightbox()">
                    
                    {{-- Grid --}}
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 auto-rows-max">
                        @forelse($galleries as $gallery)
                            <div class="relative group cursor-pointer rounded-2xl overflow-hidden aspect-square border border-slate-800 bg-slate-900"
                                 @click="openLightbox('{{ asset('storage/' . $gallery->file_path) }}', '{{ addslashes(str_replace(["\r", "\n"], ' ', $gallery->title ?? $gallery->description ?? $gallery->activity?->title ?? '')) }}')">
                                <img src="{{ asset('storage/' . $gallery->file_path) }}" 
                                     alt="{{ $gallery->title ?? $gallery->activity?->title ?? 'Gallery Image' }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                                    @if($gallery->activity)
                                        <p class="text-xs text-emerald-400 font-bold mb-1 truncate">{{ $gallery->activity->title }}</p>
                                    @endif
                                    @if($gallery->title)
                                        <p class="text-sm text-white line-clamp-2">{{ $gallery->title }}</p>
                                    @elseif($gallery->description)
                                        <p class="text-sm text-white line-clamp-2">{{ $gallery->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-20 text-center border border-dashed border-slate-800 rounded-3xl bg-slate-900/50">
                                <svg class="w-16 h-16 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <h3 class="text-xl font-bold text-white mb-2">Belum ada foto</h3>
                                <p class="text-slate-400">Galeri dokumentasi belum tersedia untuk saat ini.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Lightbox --}}
                    <div x-show="lightboxOpen" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/95 backdrop-blur-sm p-4" x-cloak>
                        <button @click="closeLightbox()" class="absolute top-6 right-6 text-slate-400 hover:text-white bg-slate-900/50 rounded-full p-2 hover:bg-red-500/50 transition-all z-10">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                        
                        <div class="relative max-w-5xl w-full max-h-full flex flex-col items-center justify-center" @click.away="closeLightbox()">
                            <img :src="currentImage" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl" 
                                 x-show="lightboxOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                            
                            <p x-show="currentCaption" x-text="currentCaption" class="text-white text-center mt-4 text-lg bg-black/50 px-4 py-2 rounded-lg backdrop-blur-md"></p>
                        </div>
                    </div>
                </div>

                {{-- Pagination --}}
                @if($galleries->hasPages())
                    <div class="mt-12">
                        {{ $galleries->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

@endsection
