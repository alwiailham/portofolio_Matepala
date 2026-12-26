<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\OrganizationProfile;
use App\Models\Period;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private ImageUploadService $imageService) {}

    public function index(): View
    {
        $profiles = OrganizationProfile::all()->keyBy('key');
        $contacts = Contact::orderBy('sort_order')->get();
        $periods  = Period::withCount('members')->orderByDesc('start_date')->get();

        return view('admin.settings.index', compact('profiles', 'contacts', 'periods'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'org_name'        => 'required|string|max:255',
            'org_description' => 'nullable|string',
            'org_vision'      => 'nullable|string',
            'org_tagline'     => 'nullable|string|max:255',
            'org_established' => 'nullable|string|max:10',
            'org_logo'        => 'nullable|image|max:2048',
        ]);

        // Update or create each profile key
        foreach ($validated as $key => $value) {
            if ($key === 'org_logo') continue;

            OrganizationProfile::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => 'text']
            );
        }

        // Handle logo upload separately
        if ($request->hasFile('org_logo')) {
            $existing = OrganizationProfile::where('key', 'org_logo')->first();
            if ($existing) {
                $this->imageService->delete($existing->value);
            }
            $logoPath = $this->imageService->upload($request->file('org_logo'), 'org', 400, 400);
            OrganizationProfile::updateOrCreate(
                ['key' => 'org_logo'],
                ['value' => $logoPath, 'type' => 'image']
            );
        }

        // Handle mission (JSON)
        if ($request->filled('org_mission')) {
            $missions = array_filter(explode("\n", $request->org_mission));
            OrganizationProfile::updateOrCreate(
                ['key' => 'org_mission'],
                ['value' => json_encode(array_values($missions)), 'type' => 'json']
            );
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function updateContact(Request $request, Contact $contact): RedirectResponse
    {
        $request->validate([
            'type'       => 'required|string|max:50',
            'label'      => 'required|string|max:100',
            'value'      => 'required|string',
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
        ]);

        $contact->update([
            'type'       => $request->type,
            'label'      => $request->label,
            'value'      => $request->value,
            'is_active'  => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order', 0),
        ]);

        return back()->with('success', 'Kontak berhasil diperbarui.');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $request->validate([
            'type'  => 'required|string|max:50',
            'label' => 'required|string|max:100',
            'value' => 'required|string',
        ]);

        Contact::create([
            'type'       => $request->type,
            'label'      => $request->label,
            'value'      => $request->value,
            'is_active'  => true,
            'sort_order' => Contact::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function destroyContact(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return back()->with('success', 'Kontak berhasil dihapus.');
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'is_active'  => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            Period::query()->update(['is_active' => false]);
        }

        Period::create([
            'name'       => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date'   => $validated['end_date'],
            'is_active'  => $isActive,
        ]);

        return back()->with('success', 'Periode kepengurusan baru berhasil ditambahkan.');
    }

    public function updatePeriod(Request $request, Period $period): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'is_active'  => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active');
        if ($isActive) {
            Period::where('id', '!=', $period->id)->update(['is_active' => false]);
        }

        $period->update([
            'name'       => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date'   => $validated['end_date'],
            'is_active'  => $isActive,
        ]);

        return back()->with('success', 'Periode kepengurusan berhasil diperbarui.');
    }

    public function toggleActivePeriod(Period $period): RedirectResponse
    {
        Period::where('id', '!=', $period->id)->update(['is_active' => false]);
        $period->update(['is_active' => true]);

        return back()->with('success', "Periode {$period->name} berhasil diaktifkan.");
    }

    public function destroyPeriod(Period $period): RedirectResponse
    {
        if ($period->is_active) {
            return back()->with('error', 'Tidak dapat menghapus periode yang sedang aktif. Silakan aktifkan periode lain terlebih dahulu.');
        }

        if ($period->members()->count() > 0) {
            return back()->with('error', "Tidak dapat menghapus periode ini karena terdapat {$period->members()->count()} data anggota terdaftar.");
        }

        $period->delete();

        return back()->with('success', 'Periode kepengurusan berhasil dihapus.');
    }
}
