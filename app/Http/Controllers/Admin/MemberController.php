<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Member;
use App\Models\Period;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function __construct(private ImageUploadService $imageService) {}

    public function index(Request $request): View
    {
        $periods   = Period::orderByDesc('start_date')->get();
        $divisions = Division::where('is_active', true)->orderBy('name')->get();

        $activePeriodId = $request->get('period_id', Period::getActive()?->id);

        $query = Member::with('division', 'period')->where('period_id', $activePeriodId);

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        if ($request->filled('position_level')) {
            $query->where('position_level', $request->position_level);
        }

        $members = $query->orderBy('sort_order')->paginate(20)->withQueryString();

        return view('admin.members.index', compact('members', 'periods', 'divisions', 'activePeriodId'));
    }

    public function create(): View
    {
        $periods   = Period::orderByDesc('start_date')->get();
        $divisions = Division::where('is_active', true)->orderBy('name')->get();

        return view('admin.members.create', compact('periods', 'divisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'period_id'      => 'required|exists:periods,id',
            'division_id'    => 'nullable|exists:divisions,id',
            'name'           => 'required|string|max:255',
            'position'       => 'required|string|max:255',
            'position_level' => 'required|in:inti,divisi',
            'photo'          => 'nullable|image|max:2048',
            'student_id'     => 'nullable|string|max:50',
            'bio'            => 'nullable|string',
            'sort_order'     => 'integer|min:0',
            'is_active'      => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $this->imageService->upload($request->file('photo'), 'members', 400, 400);
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        Member::create($validated);

        return redirect()->route('admin.members.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Member $member): View
    {
        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        $periods   = Period::orderByDesc('start_date')->get();
        $divisions = Division::where('is_active', true)->orderBy('name')->get();

        return view('admin.members.edit', compact('member', 'periods', 'divisions'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'period_id'      => 'required|exists:periods,id',
            'division_id'    => 'nullable|exists:divisions,id',
            'name'           => 'required|string|max:255',
            'position'       => 'required|string|max:255',
            'position_level' => 'required|in:inti,divisi',
            'photo'          => 'nullable|image|max:2048',
            'student_id'     => 'nullable|string|max:50',
            'bio'            => 'nullable|string',
            'sort_order'     => 'integer|min:0',
            'is_active'      => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $this->imageService->delete($member->photo);
            $validated['photo'] = $this->imageService->upload($request->file('photo'), 'members', 400, 400);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $member->update($validated);

        return redirect()->route('admin.members.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $this->imageService->delete($member->photo);
        $member->delete();

        return redirect()->route('admin.members.index')->with('success', 'Anggota berhasil dihapus.');
    }

    public function duplicateFromPeriod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'source_period_id' => 'required|exists:periods,id',
            'target_period_id' => 'required|exists:periods,id|different:source_period_id',
        ], [
            'target_period_id.different' => 'Periode tujuan harus berbeda dengan periode sumber.',
        ]);

        $sourceMembers = Member::where('period_id', $validated['source_period_id'])->get();

        if ($sourceMembers->isEmpty()) {
            return back()->with('error', 'Periode sumber tidak memiliki data anggota untuk disalin.');
        }

        $count = 0;
        foreach ($sourceMembers as $m) {
            Member::create([
                'period_id'      => $validated['target_period_id'],
                'division_id'    => $m->division_id,
                'name'           => $m->name,
                'position'       => $m->position,
                'position_level' => $m->position_level,
                'photo'          => $m->photo,
                'student_id'     => $m->student_id,
                'bio'            => $m->bio,
                'sort_order'     => $m->sort_order,
                'is_active'      => true,
            ]);
            $count++;
        }

        return redirect()->route('admin.members.index', ['period_id' => $validated['target_period_id']])
            ->with('success', "Berhasil menyalin {$count} pengurus ke periode yang dipilih.");
    }
}
