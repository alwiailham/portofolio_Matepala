<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Equipment::with('category');

        if ($request->filled('category_id')) {
            $query->where('equipment_category_id', $request->category_id);
        }
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%');
            });
        }

        $equipments  = $query->orderBy('name')->paginate(20)->withQueryString();
        $categories  = EquipmentCategory::orderBy('name')->get();

        $stats = [
            'total'    => Equipment::sum('quantity'),
            'good'     => Equipment::where('condition', 'good')->sum('quantity'),
            'fair'     => Equipment::where('condition', 'fair')->sum('quantity'),
            'broken'   => Equipment::where('condition', 'broken')->sum('quantity'),
            'lendable' => Equipment::where('is_lendable', true)->sum('quantity'),
        ];

        return view('admin.inventory.index', compact('equipments', 'categories', 'stats'));
    }

    public function categories(): View
    {
        $categories = EquipmentCategory::withCount('equipments')->orderBy('name')->get();

        return view('admin.inventory.categories', compact('categories'));
    }

    public function storeEquipment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'equipment_category_id' => 'required|exists:equipment_categories,id',
            'name'          => 'required|string|max:255',
            'code'          => 'required|string|max:50|unique:equipment,code',
            'brand'         => 'nullable|string|max:255',
            'quantity'      => 'required|integer|min:1',
            'condition'     => 'required|in:good,fair,broken',
            'is_lendable'   => 'boolean',
            'purchase_date' => 'nullable|date',
        ]);

        $validated['is_lendable'] = $request->boolean('is_lendable', true);
        Equipment::create($validated);

        return redirect()->route('admin.inventory.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function updateEquipment(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $request->validate([
            'equipment_category_id' => 'required|exists:equipment_categories,id',
            'name'          => 'required|string|max:255',
            'code'          => 'required|string|max:50|unique:equipment,code,' . $equipment->id,
            'brand'         => 'nullable|string|max:255',
            'quantity'      => 'required|integer|min:1',
            'condition'     => 'required|in:good,fair,broken',
            'is_lendable'   => 'boolean',
            'purchase_date' => 'nullable|date',
        ]);

        $validated['is_lendable'] = $request->boolean('is_lendable');
        $equipment->update($validated);

        return redirect()->route('admin.inventory.index')->with('success', 'Alat berhasil diperbarui.');
    }

    public function destroyEquipment(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();

        return redirect()->route('admin.inventory.index')->with('success', 'Alat berhasil dihapus.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:equipment_categories,name',
        ]);

        EquipmentCategory::create(['name' => $request->name]);

        return redirect()->route('admin.inventory.categories')->with('success', 'Kategori berhasil ditambahkan.');
    }
}
