<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Gallery::with('activity')->latest();

        if ($request->filled('activity_id')) {
            $query->where('activity_id', $request->activity_id);
        }

        $galleries = $query->paginate(24)->withQueryString();
        $activities = Activity::has('galleries')->orderByDesc('activity_date')->get();

        return view('frontend.gallery.index', compact('galleries', 'activities'));
    }
}
