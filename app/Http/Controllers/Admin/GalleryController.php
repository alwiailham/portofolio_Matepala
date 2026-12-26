<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Activity;
use App\Models\Division;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private ImageUploadService $imageService) {}

    public function index(Request $request): View
    {
        $query = Gallery::with(['activity', 'division', 'user'])->latest();

        if ($request->filled('activity_id')) {
            $query->where('activity_id', $request->activity_id);
        }
        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }

        $galleries = $query->paginate(20)->withQueryString();
        $activities = Activity::latest('activity_date')->get();
        $divisions = Division::where('is_active', true)->get();

        return view('admin.gallery.index', compact('galleries', 'activities', 'divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image'       => 'required|image|max:5120', // 5MB max
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'activity_id' => 'nullable|exists:activities,id',
            'division_id' => 'nullable|exists:divisions,id',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $filePath = $this->imageService->upload($request->file('image'), 'gallery', 1200, null);
            
            Gallery::create([
                'file_path'   => $filePath,
                'file_type'   => 'image',
                'title'       => $validated['title'] ?? null,
                'description' => $validated['description'] ?? null,
                'activity_id' => $validated['activity_id'] ?? null,
                'division_id' => $validated['division_id'] ?? null,
                'user_id'     => auth()->id(),
                'is_featured' => $request->boolean('is_featured'),
            ]);

            return back()->with('success', 'Foto berhasil diunggah ke galeri.');
        }

        return back()->with('error', 'Gagal mengunggah foto.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->imageService->delete($gallery->file_path);
        if ($gallery->thumbnail_path) {
            $this->imageService->delete($gallery->thumbnail_path);
        }
        
        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus dari galeri.');
    }
}
