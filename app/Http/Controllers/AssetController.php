<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Location;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with([
            'category',
            'location',
            'department'
        ]);

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('asset_code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('serial_number', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assets = $query->latest()->paginate(10)->withQueryString();

        $categories = AssetCategory::orderBy('name')->get();

        // Mengambil data lokasi untuk dropdown filter
        $locations = Location::orderBy('name')->get();

        return view('assets.index', compact(
            'assets',
            'categories',
            'locations'
        ));
    }

    public function create()
    {
        $categories = AssetCategory::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        $asset = new Asset();

        return view('assets.create', compact(
            'categories',
            'locations',
            'departments',
            'asset'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:asset_categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'department_id' => 'nullable|exists:departments,id',
            'name' => 'required|string|max:150',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'cpu' => 'nullable|string|max:150',
            'ram' => 'nullable|string|max:50',
            'storage' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:150|unique:assets,serial_number',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'assigned_to' => 'nullable|string|max:150',
            'status' => [
                'required',
                Rule::in(['Aktif', 'Rusak', 'Diperbaiki', 'Dihapuskan'])
            ],
            'description' => 'nullable|string',
        ]);

        $category = AssetCategory::findOrFail(
            $validated['category_id']
        );

        // Membuat prefix kategori
        $prefix = match (strtolower($category->name)) {
            'laptop' => 'LTP',
            'komputer', 'computer' => 'KOM',
            'printer' => 'PRN',
            'monitor' => 'MON',
            'networking', 'jaringan' => 'NET',
            default => strtoupper(substr(
                preg_replace('/[^a-z]/i', '', $category->name),
                0,
                3
            ))
        };

        // Nomor otomatis
        $number = Asset::withTrashed()->count() + 1;

        $validated['asset_code'] = 'IT-' . $prefix . '-' .
            str_pad($number, 4, '0', STR_PAD_LEFT);

        Asset::create($validated);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Aset berhasil ditambahkan!');
    }

    public function show(Asset $asset)
    {
        $asset->load([
            'category',
            'location',
            'department',
            'assignments',
            'maintenances'
        ]);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $categories = AssetCategory::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('assets.edit', compact(
            'asset',
            'categories',
            'locations',
            'departments'
        ));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:asset_categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'department_id' => 'nullable|exists:departments,id',
            'name' => 'required|string|max:150',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'cpu' => 'nullable|string|max:150',
            'ram' => 'nullable|string|max:50',
            'storage' => 'nullable|string|max:100',
            'serial_number' => [
                'nullable',
                'string',
                'max:150',
                Rule::unique('assets', 'serial_number')->ignore($asset->id)
            ],
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'assigned_to' => 'nullable|string|max:150',
            'status' => [
                'required',
                Rule::in(['Aktif', 'Rusak', 'Diperbaiki', 'Dihapuskan'])
            ],
            'description' => 'nullable|string',
        ]);

        // Kode aset tidak berubah ketika diedit
        $asset->update($validated);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Data aset berhasil diperbarui!');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()
            ->route('assets.index')
            ->with('success', 'Aset berhasil dihapus!');
    }
}
