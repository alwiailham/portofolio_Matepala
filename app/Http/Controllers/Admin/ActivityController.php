<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Division;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function __construct(private ImageUploadService $imageService) {}

    public function index(Request $request): View
    {
        $query = Activity::with('division', 'user')->latest('activity_date');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $activities = $query->paginate(15)->withQueryString();
        $divisions  = Division::where('is_active', true)->orderBy('name')->get();

        return view('admin.activities.index', compact('activities', 'divisions'));
    }

    public function create(): View
    {
        $divisions = Division::where('is_active', true)->orderBy('name')->get();

        return view('admin.activities.create', compact('divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'division_id'       => 'nullable|exists:divisions,id',
            'description'       => 'nullable|string',
            'content'           => 'required|string',
            'thumbnail'         => 'nullable|image|max:2048',
            'location'          => 'required|string|max:255',
            'activity_date'     => 'required|date',
            'activity_date_end' => 'nullable|date|after_or_equal:activity_date',
            'participant_count' => 'nullable|integer|min:0',
            'status'            => 'required|in:upcoming,ongoing,completed,cancelled',
            'is_featured'       => 'boolean',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->imageService->upload($request->file('thumbnail'), 'activities', 1200, 630);
        }

        Activity::create([
            ...$validated,
            'user_id'   => auth()->id(),
            'thumbnail' => $thumbnailPath,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil dibuat.');
    }

    public function show(Activity $activity): View
    {
        $activity->load('division', 'galleries');

        return view('admin.activities.show', compact('activity'));
    }

    public function edit(Activity $activity): View
    {
        $divisions = Division::where('is_active', true)->orderBy('name')->get();

        return view('admin.activities.edit', compact('activity', 'divisions'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'division_id'       => 'nullable|exists:divisions,id',
            'description'       => 'nullable|string',
            'content'           => 'required|string',
            'thumbnail'         => 'nullable|image|max:2048',
            'location'          => 'required|string|max:255',
            'activity_date'     => 'required|date',
            'activity_date_end' => 'nullable|date|after_or_equal:activity_date',
            'participant_count' => 'nullable|integer|min:0',
            'status'            => 'required|in:upcoming,ongoing,completed,cancelled',
            'is_featured'       => 'boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            $this->imageService->delete($activity->thumbnail);
            $validated['thumbnail'] = $this->imageService->upload($request->file('thumbnail'), 'activities', 1200, 630);
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $activity->update($validated);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $this->imageService->delete($activity->thumbnail);
        $activity->delete();

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
