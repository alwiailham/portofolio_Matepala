<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Applicant;
use App\Models\CashFlow;
use App\Models\Equipment;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Period;
use App\Models\Post;
use App\Models\RecruitmentPeriod;

class DashboardController extends Controller
{
    public function index()
    {
        $activePeriod = Period::getActive();

        $activeMembersCount = $activePeriod
            ? Member::where('period_id', $activePeriod->id)->where('is_active', true)->count()
            : 0;

        $cashBalance = CashFlow::query()
            ->when($activePeriod, fn($q) => $q->where('period_id', $activePeriod->id))
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) as balance")
            ->value('balance') ?? 0;

        $stats = [
            'posts'        => Post::count(),
            'activities'   => Activity::count(),
            'members'      => $activeMembersCount,
            'galleries'    => Gallery::count(),
            'applicants'   => Applicant::count(),
            'equipment'    => Equipment::sum('quantity'),
            'cash_balance' => $cashBalance,
        ];

        $latestPosts      = Post::with('user', 'category')->latest()->limit(5)->get();
        $latestActivities = Activity::with('division')->latest()->limit(5)->get();
        $latestApplicants = Applicant::with('recruitmentPeriod')->latest()->limit(5)->get();
        $openRecruitment  = RecruitmentPeriod::where('is_open', true)->first();

        return view('admin.dashboard', compact(
            'stats',
            'latestPosts',
            'latestActivities',
            'latestApplicants',
            'openRecruitment',
            'activePeriod'
        ));
    }
}
