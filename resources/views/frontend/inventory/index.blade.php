@extends('frontend.layouts.app')

@section('title', 'Peminjaman Alat MATEPALA')

@section('content')

{{-- Header --}}
<section class="pt-24 pb-12 lg:pt-32 lg:pb-16 bg-slate-900 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-6">Peminjaman Alat</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Daftar inventaris perlengkapan alam bebas MATEPALA yang dapat dipinjam oleh anggota dan pihak eksternal.
        </p>
    </div>
</section>

{{-- Content --}}
<section class="py-12 bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col lg:flex-row gap-8">
            
            {{-- Main Content --}}
            <div class="lg:w-3/4">
                
                {{-- Mobile Filters --}}
                <div class="lg:hidden mb-8 space-y-4">
                    <form action="{{ route('inventory.index') }}" method="GET" class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari alat (nama, merk)..." 
                               class="w-full rounded-2xl border border-slate-800 bg-slate-900 pl-12 pr-4 py-3 text-white focus:ring-2 focus:ring-emerald-500">
                        <svg class="w-5 h-5 text-slate-500 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </form>
                    
                    <div class="flex overflow-x-auto gap-2 pb-2 scrollbar-hide">
                        <a href="{{ route('inventory.index') }}" class="shrink-0 px-4 py-2 rounded-full text-sm font-medium {{ !request('category_id') ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">Semua Kategori</a>
                        @foreach($categories as $category)
                            <a href="{{ route('inventory.index', ['category_id' => $category->id]) }}" 
                               class="shrink-0 px-4 py-2 rounded-full text-sm font-medium {{ request('category_id') == $category->id ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @forelse($equipments as $equipment)
                        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 hover:border-emerald-500/50 transition-colors flex flex-col h-full relative group">
                            
                            {{-- Condition Badge --}}
                            <div class="absolute top-4 right-4">
                                @if($equipment->condition == 'good')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Baik
                                    </span>
                                @elseif($equipment->condition == 'fair')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-400 text-xs font-bold border border-amber-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Layak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-500/10 text-red-400 text-xs font-bold border border-red-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Rusak
                                    </span>
                                @endif
                            </div>

                            <div class="w-16 h-16 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-400 mb-6 group-hover:bg-emerald-500/10 group-hover:text-emerald-400 transition-colors">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </div>
                            
                            <div class="flex-1">
                                <h3 class="font-heading text-lg font-bold text-white mb-1 group-hover:text-emerald-400 transition-colors">{{ $equipment->name }}</h3>
                                <p class="text-xs text-slate-500 font-medium mb-4">{{ $equipment->category->name ?? 'Tanpa Kategori' }} @if($equipment->brand) &bull; {{ $equipment->brand }} @endif</p>
                                
                                <div class="flex items-center gap-4 text-sm mt-4 pt-4 border-t border-slate-800">
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-500 uppercase tracking-wider font-bold mb-0.5">Kode</span>
                                        <span class="font-mono text-slate-300 bg-slate-800 px-2 py-0.5 rounded text-xs">{{ $equipment->code }}</span>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-xs text-slate-500 uppercase tracking-wider font-bold mb-0.5">Stok</span>
                                        <span class="font-bold text-white">{{ $equipment->quantity }} unit</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-16 text-center border border-dashed border-slate-800 rounded-3xl bg-slate-900/50">
                            <svg class="w-16 h-16 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <h3 class="text-xl font-bold text-white mb-2">Tidak ada alat ditemukan</h3>
                            <p class="text-slate-400">Peralatan yang Anda cari tidak tersedia atau sedang tidak dapat dipinjam.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($equipments->hasPages())
                    <div class="mt-12">
                        {{ $equipments->links() }}
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="hidden lg:block lg:w-1/4 space-y-8">
                
                {{-- Search --}}
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6">
                    <h3 class="font-heading font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Cari Alat
                    </h3>
                    <form action="{{ route('inventory.index') }}" method="GET">
                        @if(request('category_id')) <input type="hidden" name="category_id" value="{{ request('category_id') }}"> @endif
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama alat..." 
                               class="w-full rounded-xl border border-slate-800 bg-slate-950 px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </form>
                </div>

                {{-- Categories --}}
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6">
                    <h3 class="font-heading font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Kategori Alat
                    </h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('inventory.index') }}" class="flex items-center text-sm py-2 group">
                                <span class="{{ !request('category_id') ? 'text-emerald-400 font-bold' : 'text-slate-400 group-hover:text-emerald-400' }} transition-colors">Semua Alat</span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('inventory.index', ['category_id' => $category->id]) }}" class="flex items-center text-sm py-2 group">
                                <span class="{{ request('category_id') == $category->id ? 'text-emerald-400 font-bold' : 'text-slate-400 group-hover:text-emerald-400' }} transition-colors">
                                    {{ $category->name }}
                                </span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- How to borrow info --}}
                <div class="bg-gradient-to-br from-emerald-500/20 to-teal-500/10 border border-emerald-500/30 rounded-3xl p-6">
                    <h3 class="font-heading font-bold text-white mb-3 text-lg">Prosedur Peminjaman</h3>
                    <ol class="text-sm text-slate-300 space-y-3 list-decimal list-inside marker:text-emerald-500">
                        <li>Cek ketersediaan alat di halaman ini.</li>
                        <li>Hubungi divisi logistik MATEPALA via WhatsApp.</li>
                        <li>Isi form peminjaman yang diberikan admin.</li>
                        <li>Ambil alat di sekretariat pada waktu yang disepakati.</li>
                    </ol>
                    <div class="mt-6 pt-4 border-t border-emerald-500/20">
                        <a href="https://wa.me/?text={{ urlencode('Halo Logistik MATEPALA, saya ingin meminjam alat...') }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-500 text-white font-bold hover:bg-emerald-400 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.005-5.074 4.138-9.206 9.214-9.206 5.083 0 9.213 4.134 9.213 9.206 0 5.074-4.136 9.206-9.213 9.206.002-.001.002-.001-.002-.001z"/></svg>
                            Hubungi Admin Logistik
                        </a>
                    </div>
                </div>

            </aside>
            
        </div>
    </div>
</section>

@endsection
