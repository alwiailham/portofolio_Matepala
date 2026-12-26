<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $query = Activity::with('division');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $activities = $query->orderBy('activity_date', 'desc')->paginate(12)->withQueryString();

        return view('frontend.activities.index', compact('activities'));
    }

    public function show(Activity $activity): View
    {
        $activity->load('division');
        
        // Find other related activities
        $relatedActivities = Activity::where('id', '!=', $activity->id)
            ->where(function($q) use ($activity) {
                if ($activity->division_id) {
                    $q->where('division_id', $activity->division_id);
                }
            })
            ->orderBy('activity_date', 'desc')
            ->take(3)
            ->get();

        return view('frontend.activities.show', compact('activity', 'relatedActivities'));
    }
}
