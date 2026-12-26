@extends('admin.layouts.app')

@section('title', 'Data Pendaftar')
@section('page-header')
@section('page-title', 'Data Pendaftar')
@section('page-subtitle', 'Kelola status kelulusan calon anggota MATEPALA')
@section('page-actions')
    <a href="{{ route('admin.recruitment.periods') }}"
       class="flex items-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-700 transition-colors border border-slate-700">
        Kelola Periode
    </a>
@endsection

@section('content')

{{-- Filters --}}
<div class="mb-6 flex flex-col sm:flex-row gap-3">
    <form method="GET" class="flex flex-1 flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-slate-400 mb-1">Cari Pendaftar</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, NIM, atau Email..."
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
        </div>
        
        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Periode Rekrutmen</label>
            <select name="period_id" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500" onchange="this.form.submit()">
                <option value="">Semua Periode</option>
                @foreach($periods as $period)
                    <option value="{{ $period->id }}" @selected(request('period_id') == $period->id)>{{ $period->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-400 mb-1">Status</label>
            <select name="status" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Semua Status</option>
                <option value="pending"   @selected(request('status') === 'pending')>Pending</option>
                <option value="interview" @selected(request('status') === 'interview')>Wawancara</option>
                <option value="accepted"  @selected(request('status') === 'accepted')>Diterima</option>
                <option value="rejected"  @selected(request('status') === 'rejected')>Ditolak</option>
            </select>
        </div>
        
        <button type="submit" class="rounded-xl bg-slate-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-600 transition-colors">
            Filter
        </button>
        
        @if (request()->hasAny(['search', 'period_id', 'status']))
            <a href="{{ route('admin.recruitment.applicants') }}" class="rounded-xl bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/20 transition-colors">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-800 text-left bg-slate-800/50">
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Data Pendaftar</th>
                <th class="hidden md:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Kontak</th>
                <th class="hidden lg:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Waktu Daftar</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse ($applicants as $applicant)
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 shrink-0 rounded-full bg-gradient-to-br from-slate-600 to-slate-700 flex items-center justify-center text-sm font-bold text-white shadow-inner">
                            {{ substr($applicant->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-bold text-white">{{ $applicant->name }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">NIM: {{ $applicant->student_id }}</p>
                            <p class="text-[10px] text-emerald-500 mt-0.5">{{ $applicant->recruitmentPeriod->name }}</p>
                        </div>
                    </div>
                </td>
                <td class="hidden md:table-cell px-5 py-4 text-slate-300">
                    <p>{{ $applicant->email }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $applicant->phone }}</p>
                </td>
                <td class="hidden lg:table-cell px-5 py-4 text-slate-300">
                    {{ $applicant->created_at->format('d M Y, H:i') }}
                </td>
                <td class="px-5 py-4">
                    <span @class([
                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold',
                        'bg-slate-500/15 text-slate-400'     => $applicant->status === 'pending',
                        'bg-blue-500/15 text-blue-400'       => $applicant->status === 'interview',
                        'bg-emerald-500/15 text-emerald-400' => $applicant->status === 'accepted',
                        'bg-red-500/15 text-red-400'         => $applicant->status === 'rejected',
                    ])>
                        <span @class([
                            'w-1.5 h-1.5 rounded-full',
                            'bg-slate-500'   => $applicant->status === 'pending',
                            'bg-blue-500'    => $applicant->status === 'interview',
                            'bg-emerald-500' => $applicant->status === 'accepted',
                            'bg-red-500'     => $applicant->status === 'rejected',
                        ])></span>
                        {{ ucfirst($applicant->status) }}
                    </span>
                </td>
                <td class="px-5 py-4 text-right">
                    <button type="button" 
                            x-data 
                            @click="$dispatch('open-modal', 'update-status-{{ $applicant->id }}')"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700 font-medium transition-colors border border-slate-700">
                        Ubah Status
                    </button>

                    {{-- Update Status Modal --}}
                    <div x-data="{ open: false }" 
                         @open-modal.window="if ($event.detail === 'update-status-{{ $applicant->id }}') open = true"
                         x-show="open" 
                         class="fixed inset-0 z-50 overflow-y-auto" 
                         x-cloak>
                        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                            <div x-show="open" @click="open = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"></div>

                            <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                                
                                <form action="{{ route('admin.recruitment.applicants.update-status', $applicant) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="px-6 py-5 border-b border-slate-800 text-left">
                                        <h3 class="text-lg font-bold text-white">Update Status Pendaftar</h3>
                                        <p class="text-sm text-slate-400 mt-1">{{ $applicant->name }} ({{ $applicant->student_id }})</p>
                                    </div>
                                    
                                    <div class="px-6 py-5 space-y-4 text-left">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Status Baru</label>
                                            <select name="status" class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                                <option value="pending"   @selected($applicant->status === 'pending')>Pending</option>
                                                <option value="interview" @selected($applicant->status === 'interview')>Wawancara</option>
                                                <option value="accepted"  @selected($applicant->status === 'accepted')>Diterima</option>
                                                <option value="rejected"  @selected($applicant->status === 'rejected')>Ditolak</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Catatan (Opsional)</label>
                                            <textarea name="notes" rows="3" placeholder="Tambahkan catatan wawancara atau alasan penolakan..."
                                                      class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500">{{ $applicant->notes }}</textarea>
                                        </div>
                                    </div>

                                    <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-800 flex justify-end gap-3">
                                        <button type="button" @click="open = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">
                                            Batal
                                        </button>
                                        <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="py-16 text-center text-slate-500">
                    <svg class="mx-auto w-12 h-12 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <p>Belum ada pendaftar yang sesuai kriteria.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($applicants->hasPages())
    <div class="border-t border-slate-800 px-5 py-4">
        {{ $applicants->links() }}
    </div>
    @endif
</div>

@endsection
