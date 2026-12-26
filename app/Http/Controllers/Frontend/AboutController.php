<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\OrganizationProfile;
use App\Models\Member;
use App\Models\Period;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        // Get all organization profiles
        $profiles = OrganizationProfile::all()->keyBy('key');
        
        // Get active period
        $activePeriod = Period::getActive();
        
        // Get members for active period, grouped by position level or division
        $members = collect();
        if ($activePeriod) {
            $members = Member::with('division')
                ->where('period_id', $activePeriod->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }
        
        $intiMembers = $members->where('position_level', 'inti')->values();
        $divisionMembers = $members->where('position_level', 'divisi')->groupBy('division.name');

        return view('frontend.about', compact('profiles', 'activePeriod', 'intiMembers', 'divisionMembers'));
    }
}
