<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function __construct(private ImageUploadService $imageService) {}

    public function index(): View
    {
        $divisions = Division::withCount('members')->orderBy('name')->get();

        return view('admin.divisions.index', compact('divisions'));
    }

    public function create(): View
    {
        return view('admin.divisions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:divisions,name',
            'description' => 'nullable|string',
            'vision'      => 'nullable|string',
            'mission'     => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'is_active'   => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $this->imageService->upload($request->file('cover_image'), 'divisions', 1200, 630);
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        Division::create($validated);

        return redirect()->route('admin.divisions.index')->with('success', 'Divisi berhasil dibuat.');
    }

    public function show(Division $division): View
    {
        $division->load('members', 'activities');

        return view('admin.divisions.show', compact('division'));
    }

    public function edit(Division $division): View
    {
        return view('admin.divisions.edit', compact('division'));
    }

    public function update(Request $request, Division $division): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:divisions,name,' . $division->id,
            'description' => 'nullable|string',
            'vision'      => 'nullable|string',
            'mission'     => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'is_active'   => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            $this->imageService->delete($division->cover_image);
            $validated['cover_image'] = $this->imageService->upload($request->file('cover_image'), 'divisions', 1200, 630);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $division->update($validated);

        return redirect()->route('admin.divisions.index')->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Division $division): RedirectResponse
    {
        $this->imageService->delete($division->cover_image);
        $division->delete();

        return redirect()->route('admin.divisions.index')->with('success', 'Divisi berhasil dihapus.');
    }
}
