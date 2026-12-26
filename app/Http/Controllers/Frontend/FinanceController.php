<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CashFlow;
use App\Models\OrganizationProfile;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(Request $request): View
    {
        $profiles = OrganizationProfile::all()->keyBy('key');
        $periods = Period::orderByDesc('start_date')->get();
        $activePeriod = Period::getActive();

        $selectedPeriodId = $request->get('period_id', $activePeriod?->id ?? 'all');

        $query = CashFlow::with(['period']);

        if ($selectedPeriodId && $selectedPeriodId !== 'all') {
            $query->where('period_id', $selectedPeriodId);
        }

        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Stats calculation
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

        return view('frontend.finances.index', compact(
            'profiles',
            'periods',
            'activePeriod',
            'selectedPeriodId',
            'stats',
            'transactions'
        ));
    }
}

