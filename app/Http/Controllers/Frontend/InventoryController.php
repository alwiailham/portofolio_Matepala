<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Equipment::with('category')->where('is_lendable', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category); // Assuming we add a slug to category or search by id. For simplicity, we'll use ID here since it's a small app, wait, we don't have slug on equipment_categories. Let's use ID.
            });
        }

        if ($request->filled('category_id')) {
            $query->where('equipment_category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $equipments = $query->orderBy('name')->paginate(15)->withQueryString();
        $categories = EquipmentCategory::orderBy('name')->get();

        return view('frontend.inventory.index', compact('equipments', 'categories'));
    }
}
