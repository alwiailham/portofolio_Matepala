@extends('admin.layouts.app')

@section('title', 'Transparansi Uang Kas')
@section('page-header', true)
@section('page-title', 'Keuangan & Uang Kas')
@section('page-subtitle', 'Kelola pencatatan uang masuk dan uang keluar organisasi secara transparan')
@section('page-actions')
    <button type="button" @click="$dispatch('open-modal', 'create-transaction')"
       class="flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Catat Transaksi
    </button>
@endsection

@section('content')

{{-- Summary Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    {{-- Saldo Akhir --}}
    <div class="stat-card rounded-2xl p-6 relative overflow-hidden border border-slate-800">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sisa Saldo Kas</span>
            <div class="p-2.5 rounded-xl bg-emerald-500/15 text-emerald-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold {{ $stats['balance'] >= 0 ? 'text-white' : 'text-rose-400' }}">
            Rp {{ number_format($stats['balance'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-slate-400 mt-2">
            @if($selectedPeriodId === 'all')
                Akumulasi Seluruh Periode
            @else
                Periode: {{ $periods->firstWhere('id', $selectedPeriodId)?->name ?? 'Aktif' }}
            @endif
        </p>
    </div>

    {{-- Total Uang Masuk --}}
    <div class="stat-card rounded-2xl p-6 relative overflow-hidden border border-slate-800">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Total Uang Masuk</span>
            <div class="p-2.5 rounded-xl bg-emerald-500/15 text-emerald-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-emerald-400">
            + Rp {{ number_format($stats['income'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-slate-400 mt-2">Pemasukan kas yang tercatat</p>
    </div>

    {{-- Total Uang Keluar --}}
    <div class="stat-card rounded-2xl p-6 relative overflow-hidden border border-slate-800">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-semibold uppercase tracking-wider text-rose-400">Total Uang Keluar</span>
            <div class="p-2.5 rounded-xl bg-rose-500/15 text-rose-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-rose-400">
            - Rp {{ number_format($stats['expense'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-slate-400 mt-2">Pengeluaran & operasional</p>
    </div>
</div>

{{-- Filters & Search --}}
<div class="mb-6 rounded-2xl border border-slate-800 bg-slate-900 p-4">
    <form method="GET" action="{{ route('admin.finances.index') }}" class="flex flex-col md:flex-row gap-3 items-end">
        {{-- Periode --}}
        <div class="w-full md:w-56">
            <label class="block text-xs font-medium text-slate-400 mb-1">Periode Kepengurusan</label>
            <select name="period_id" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500" onchange="this.form.submit()">
                <option value="all" @selected($selectedPeriodId === 'all')>Semua Periode</option>
                @foreach($periods as $period)
                    <option value="{{ $period->id }}" @selected($selectedPeriodId == $period->id)>
                        {{ $period->name }} {{ $period->is_active ? '(Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tipe Transaksi --}}
        <div class="w-full md:w-44">
            <label class="block text-xs font-medium text-slate-400 mb-1">Jenis Transaksi</label>
            <select name="type" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500" onchange="this.form.submit()">
                <option value="">Semua Jenis</option>
                <option value="income" @selected(request('type') === 'income')>Uang Masuk</option>
                <option value="expense" @selected(request('type') === 'expense')>Uang Keluar</option>
            </select>
        </div>

        {{-- Pencarian --}}
        <div class="flex-1 w-full">
            <label class="block text-xs font-medium text-slate-400 mb-1">Cari Keterangan</label>
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cth: Iuran kas, sewa alat..." class="w-full rounded-xl border border-slate-700 bg-slate-800 pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-xl bg-slate-700 hover:bg-slate-600 px-4 py-2 text-sm font-semibold text-white transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['period_id', 'type', 'search', 'category']))
                <a href="{{ route('admin.finances.index') }}" class="rounded-xl border border-slate-700 px-3 py-2 text-sm text-slate-400 hover:text-white transition-colors">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Transactions Table --}}
<div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-300">
            <thead class="border-b border-slate-800 bg-slate-950/50 text-xs font-bold uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-5 py-4">Tanggal</th>
                    <th class="px-5 py-4">Keterangan Transaksi</th>
                    <th class="px-5 py-4">Kategori</th>
                    <th class="px-5 py-4">Tipe</th>
                    <th class="px-5 py-4 text-right">Nominal</th>
                    <th class="px-5 py-4 text-center">Bukti</th>
                    <th class="px-5 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-800/40 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-400">
                            {{ $trx->transaction_date->format('d M Y') }}
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-white">{{ $trx->title }}</p>
                            @if($trx->description)
                                <p class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $trx->description }}</p>
                            @endif
                            @if($trx->period)
                                <span class="inline-block text-[10px] text-slate-500 mt-1">{{ $trx->period->name }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="rounded-full bg-slate-800 border border-slate-700 px-2.5 py-1 text-xs text-slate-300">
                                {{ $trx->category ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            @if($trx->isIncome())
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400 border border-emerald-500/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                                    Uang Masuk
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/10 px-2.5 py-1 text-xs font-medium text-rose-400 border border-rose-500/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                                    Uang Keluar
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-right font-bold text-sm {{ $trx->isIncome() ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $trx->isIncome() ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-center">
                            @if($trx->receipt)
                                <button type="button" 
                                        @click="$dispatch('preview-receipt', '{{ asset('storage/' . $trx->receipt) }}')"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 hover:text-white transition-colors border border-slate-700">
                                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Bukti
                                </button>
                            @else
                                <span class="text-xs text-slate-600">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" 
                                        @click="$dispatch('open-modal', { name: 'edit-transaction', transaction: { id: {{ $trx->id }}, type: '{{ $trx->type }}', title: '{{ addslashes($trx->title) }}', category: '{{ addslashes($trx->category) }}', amount: {{ $trx->amount }}, transaction_date: '{{ $trx->transaction_date->format('Y-m-d') }}', period_id: {{ $trx->period_id ?? 'null' }}, description: '{{ addslashes($trx->description ?? '') }}' } })"
                                        class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('admin.finances.destroy', $trx) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-16 text-center text-slate-500">
                            <svg class="mx-auto w-12 h-12 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <p class="text-base font-medium text-slate-400">Belum ada transaksi kas yang dicatat</p>
                            <p class="text-xs text-slate-500 mt-1">Klik tombol "Catat Transaksi" untuk memasukkan data kas masuk atau keluar.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($transactions->hasPages())
    <div class="border-t border-slate-800 px-5 py-4">
        {{ $transactions->links() }}
    </div>
    @endif
</div>

{{-- Modal: Catat Transaksi Baru --}}
<div x-data="{ open: false, type: 'income' }" 
     @open-modal.window="if ($event.detail === 'create-transaction') open = true"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            <form action="{{ route('admin.finances.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white">Catat Transaksi Kas</h3>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <div class="px-6 py-5 space-y-4 max-h-[75vh] overflow-y-auto">
                    {{-- Type Selector --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Jenis Transaksi</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="income" x-model="type" class="sr-only">
                                <div class="p-3 rounded-xl border text-center transition-all flex items-center justify-center gap-2"
                                     :class="type === 'income' ? 'border-emerald-500 bg-emerald-500/15 text-emerald-400 font-bold shadow-lg shadow-emerald-500/10' : 'border-slate-700 bg-slate-800 text-slate-400 hover:border-slate-600'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                                    Uang Masuk
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="expense" x-model="type" class="sr-only">
                                <div class="p-3 rounded-xl border text-center transition-all flex items-center justify-center gap-2"
                                     :class="type === 'expense' ? 'border-rose-500 bg-rose-500/15 text-rose-400 font-bold shadow-lg shadow-rose-500/10' : 'border-slate-700 bg-slate-800 text-slate-400 hover:border-slate-600'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                                    Uang Keluar
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Title --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Keterangan / Nama Transaksi</label>
                        <input type="text" name="title" required placeholder="Cth: Iuran Wajib Bulan Mei 2026, Pembelian Tali Webbing..." class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>

                    {{-- Category & Amount --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Kategori</label>
                            <select name="category" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                <template x-if="type === 'income'">
                                    <optgroup label="Kategori Pemasukan">
                                        @foreach($incomeCategories as $cat)
                                            <option value="{{ $cat }}">{{ $cat }}</option>
                                        @endforeach
                                    </optgroup>
                                </template>
                                <template x-if="type === 'expense'">
                                    <optgroup label="Kategori Pengeluaran">
                                        @foreach($expenseCategories as $cat)
                                            <option value="{{ $cat }}">{{ $cat }}</option>
                                        @endforeach
                                    </optgroup>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Nominal (Rp)</label>
                            <input type="number" name="amount" min="1" step="1" required placeholder="Cth: 150000" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    {{-- Date & Period --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Transaksi</label>
                            <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Periode Kepengurusan</label>
                            <select name="period_id" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                @foreach($periods as $period)
                                    <option value="{{ $period->id }}" @selected($activePeriod?->id == $period->id)>{{ $period->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Catatan / Rincian Tambahan (Opsional)</label>
                        <textarea name="description" rows="2" placeholder="Catatan detail mengenai transaksi..." class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500"></textarea>
                    </div>

                    {{-- Receipt / Kwitansi --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Foto Bukti / Struk / Kwitansi (Opsional)</label>
                        <input type="file" name="receipt" accept="image/*" class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-emerald-400 hover:file:bg-slate-700 cursor-pointer">
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Edit Transaksi --}}
<div x-data="{ open: false, trx: {} }" 
     @open-modal.window="if ($event.detail.name === 'edit-transaction') { open = true; trx = $event.detail.transaction; }"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>
        
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
            <form :action="'{{ url('admin/finances') }}/' + trx.id" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white">Edit Transaksi Kas</h3>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <div class="px-6 py-5 space-y-4 max-h-[75vh] overflow-y-auto">
                    {{-- Type Selector --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Jenis Transaksi</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="income" x-model="trx.type" class="sr-only">
                                <div class="p-3 rounded-xl border text-center transition-all flex items-center justify-center gap-2"
                                     :class="trx.type === 'income' ? 'border-emerald-500 bg-emerald-500/15 text-emerald-400 font-bold' : 'border-slate-700 bg-slate-800 text-slate-400'">
                                    Uang Masuk
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="expense" x-model="trx.type" class="sr-only">
                                <div class="p-3 rounded-xl border text-center transition-all flex items-center justify-center gap-2"
                                     :class="trx.type === 'expense' ? 'border-rose-500 bg-rose-500/15 text-rose-400 font-bold' : 'border-slate-700 bg-slate-800 text-slate-400'">
                                    Uang Keluar
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Keterangan / Nama Transaksi</label>
                        <input type="text" name="title" :value="trx.title" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Kategori</label>
                            <input type="text" name="category" :value="trx.category" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Nominal (Rp)</label>
                            <input type="number" name="amount" min="1" step="1" :value="trx.amount" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Transaksi</label>
                            <input type="date" name="transaction_date" :value="trx.transaction_date" required class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Periode Kepengurusan</label>
                            <select name="period_id" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                @foreach($periods as $period)
                                    <option value="{{ $period->id }}" :selected="trx.period_id == {{ $period->id }}">{{ $period->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Catatan Tambahan</label>
                        <textarea name="description" rows="2" :value="trx.description" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Ganti Foto Bukti (Opsional)</label>
                        <input type="file" name="receipt" accept="image/*" class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-emerald-400 hover:file:bg-slate-700 cursor-pointer">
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

{{-- Modal: Preview Bukti / Receipt --}}
<div x-data="{ open: false, src: '' }" 
     @preview-receipt.window="open = true; src = $event.detail"
     x-show="open" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open" @click="open = false" class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"></div>
        <div x-show="open" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 p-2 shadow-2xl max-w-xl w-full">
            <div class="flex justify-between items-center p-3 border-b border-slate-800 mb-2">
                <span class="text-xs font-semibold text-slate-300">Foto Bukti / Struk Transaksi</span>
                <button type="button" @click="open = false" class="text-slate-400 hover:text-white text-sm">✕ Tutup</button>
            </div>
            <div class="flex justify-center p-2 bg-slate-950 rounded-xl overflow-hidden">
                <img :src="src" alt="Bukti Kwitansi" class="max-h-[70vh] object-contain rounded-lg">
            </div>
        </div>
    </div>
</div>

@endsection

