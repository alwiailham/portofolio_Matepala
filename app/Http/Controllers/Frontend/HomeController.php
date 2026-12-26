<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Activity;
use App\Models\Division;
use App\Models\OrganizationProfile;
use App\Models\RecruitmentPeriod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Get hero tagline and description
        $profiles = OrganizationProfile::whereIn('key', ['org_name', 'org_tagline', 'org_description', 'org_logo'])->get()->keyBy('key');
        
        // Latest active news
        $recentPosts = Post::with('category')
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(3)
            ->get();
            
        // Featured or upcoming activities
        $featuredActivities = Activity::with('division')
            ->whereIn('status', ['upcoming', 'ongoing'])
            ->orderBy('activity_date', 'asc')
            ->take(3)
            ->get();
            
        // Divisions for overview
        $divisions = Division::where('is_active', true)->get();
        
        // Check for active recruitment
        $activeRecruitment = RecruitmentPeriod::where('is_open', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        return view('frontend.home', compact(
            'profiles', 
            'recentPosts', 
            'featuredActivities', 
            'divisions', 
            'activeRecruitment'
        ));
    }
}
