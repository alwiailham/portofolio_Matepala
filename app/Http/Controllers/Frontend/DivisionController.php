<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function index(): View
    {
        // Load divisions with active status
        $divisions = Division::where('is_active', true)
            ->withCount(['members', 'activities'])
            ->get();

        return view('frontend.divisions.index', compact('divisions'));
    }

    public function show(Division $division): View
    {
        if (!$division->is_active) {
            abort(404);
        }

        // Load members belonging to this division
        $division->load(['members' => function ($query) {
            $query->with('period')->latest();
        }]);

        // Load activities belonging to this division
        $activities = $division->activities()
            ->latest('activity_date')
            ->paginate(6);

        // Load gallery related to this division
        $galleries = $division->galleries()
            ->latest()
            ->take(8)
            ->get();

        return view('frontend.divisions.show', compact('division', 'activities', 'galleries'));
    }
}
