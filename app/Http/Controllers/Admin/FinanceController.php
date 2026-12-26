<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashFlow;
use App\Models\Period;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function __construct(private ImageUploadService $imageService) {}

    public function index(Request $request): View
    {
        $periods = Period::orderByDesc('start_date')->get();
        $activePeriod = Period::getActive();

        $selectedPeriodId = $request->get('period_id', $activePeriod?->id);

        $query = CashFlow::with(['period', 'user']);

        if ($selectedPeriodId && $selectedPeriodId !== 'all') {
            $query->where('period_id', $selectedPeriodId);
        }

        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Stats calculation based on selected period
        $statsQuery = CashFlow::query();
        if ($selectedPeriodId && $selectedPeriodId !== 'all') {
            $statsQuery->where('period_id', $selectedPeriodId);
        }

        $totalIncome  = (clone $statsQuery)->where('type', 'income')->sum('amount');
        $totalExpense = (clone $statsQuery)->where('type', 'expense')->sum('amount');
        $balance      = $totalIncome - $totalExpense;

        $stats = [
            'income'  => $totalIncome,
            'expense' => $totalExpense,
            'balance' => $balance,
        ];

        $transactions = $query->orderByDesc('transaction_date')
                              ->orderByDesc('id')
                              ->paginate(15)
                              ->withQueryString();

        $incomeCategories = [
            'Iuran Kas Anggota',
            'Donasi / Sponsorship',
            'Dana Usaha (Danus)',
            'Bantuan Kampus / Fakultas',
            'Registrasi Kegiatan',
            'Lain-lain',
        ];

        $expenseCategories = [
            'Operasional Sekretariat',
            'Kegiatan / Ekspedisi Alam',
            'Pengadaan & Perawatan Alat',
            'Konsumsi & Pertemuan',
            'Administrasi & Kesekretariatan',
            'Sosial & Humas',
            'Lain-lain',
        ];

        return view('admin.finances.index', compact(
            'transactions',
            'periods',
            'activePeriod',
            'selectedPeriodId',
            'stats',
            'incomeCategories',
            'expenseCategories'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type'             => 'required|in:income,expense',
            'title'            => 'required|string|max:255',
            'category'         => 'required|string|max:100',
            'amount'           => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'period_id'        => 'nullable|exists:periods,id',
            'description'      => 'nullable|string',
            'receipt'          => 'nullable|image|max:3072',
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt'] = $this->imageService->upload($request->file('receipt'), 'finances', 1000);
        }

        $validated['user_id'] = auth()->id();

        CashFlow::create($validated);

        return back()->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function update(Request $request, CashFlow $finance): RedirectResponse
    {
        $validated = $request->validate([
            'type'             => 'required|in:income,expense',
            'title'            => 'required|string|max:255',
            'category'         => 'required|string|max:100',
            'amount'           => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'period_id'        => 'nullable|exists:periods,id',
            'description'      => 'nullable|string',
            'receipt'          => 'nullable|image|max:3072',
        ]);

        if ($request->hasFile('receipt')) {
            if ($finance->receipt) {
                $this->imageService->delete($finance->receipt);
            }
            $validated['receipt'] = $this->imageService->upload($request->file('receipt'), 'finances', 1000);
        }

        $finance->update($validated);

        return back()->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    public function destroy(CashFlow $finance): RedirectResponse
    {
        if ($finance->receipt) {
            $this->imageService->delete($finance->receipt);
        }

        $finance->delete();

        return back()->with('success', 'Transaksi kas berhasil dihapus.');
    }
}

