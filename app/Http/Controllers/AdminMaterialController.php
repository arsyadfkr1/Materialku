<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminMaterialController extends Controller
{
    /**
     * Menampilkan daftar produk material untuk admin.
     */
    public function index(Request $request): Response
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');
        $availability = $request->query('availability');

        $query = Material::with('category')->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('spec_badge', 'like', "%{$search}%");
            });
        }

        if ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }

        if ($availability && $availability !== 'all') {
            $query->where('availability_status', $availability);
        }

        $materials = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $stats = [
            'total'      => Material::count(),
            'active'     => Material::where('is_active', true)->count(),
            'available'  => Material::where('availability_status', 'available')->count(),
            'calculator' => Material::where('calculator_enabled', true)->count(),
        ];

        return Inertia::render('Admin/Materials/Index', [
            'materials'  => $materials,
            'categories' => $categories,
            'stats'      => $stats,
            'filters'    => [
                'search'       => $search ?? '',
                'category_id'  => $categoryId ?? 'all',
                'availability' => $availability ?? 'all',
            ],
        ]);
    }

    /**
     * Menyimpan produk material baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMaterial($request);

        $imagePath = $validated['image_path'] ?? null;
        if ($request->hasFile('image_file')) {
            $storedPath = $request->file('image_file')->store('materials', 'public');
            $imagePath = '/storage/' . $storedPath;
        }

        $slug = $this->generateUniqueSlug($validated['name']);

        Material::create([
            'category_id'               => $validated['category_id'],
            'name'                      => $validated['name'],
            'slug'                      => $slug,
            'price'                     => $validated['price'],
            'sale_unit'                 => $validated['sale_unit'],
            'spec_badge'                => $validated['spec_badge'] ?? null,
            'unit_detail'               => $validated['unit_detail'] ?? null,
            'sub_price_badge'           => $validated['sub_price_badge'] ?? null,
            'description'               => $validated['description'] ?? null,
            'image_path'                => $imagePath,
            'is_active'                 => (bool) ($validated['is_active'] ?? true),
            'availability_status'       => $validated['availability_status'],
            'stock_badge'               => $validated['stock_badge'] ?? null,
            'calculator_enabled'        => (bool) ($validated['calculator_enabled'] ?? false),
            'calculation_type'          => $validated['calculation_type'] ?? 'none',
            'coverage_per_box'          => $validated['coverage_per_box'] ?? null,
            'spread_per_liter_per_coat' => $validated['spread_per_liter_per_coat'] ?? null,
            'package_volume_liters'     => $validated['package_volume_liters'] ?? null,
            'default_coats'             => $validated['default_coats'] ?? null,
            'waste_ratio'               => $validated['waste_ratio'] ?? 0.10,
            'calculation_note'          => $validated['calculation_note'] ?? null,
        ]);

        return back()->with('success', "Produk \"{$validated['name']}\" berhasil ditambahkan.");
    }

    /**
     * Memperbarui data produk material.
     */
    public function update(Request $request, Material $material): RedirectResponse
    {
        $validated = $this->validateMaterial($request);

        $imagePath = $validated['image_path'] ?? $material->image_path;
        if ($request->hasFile('image_file')) {
            if ($material->image_path && str_starts_with($material->image_path, '/storage/')) {
                $oldRelative = str_replace('/storage/', '', $material->image_path);
                Storage::disk('public')->delete($oldRelative);
            }
            $storedPath = $request->file('image_file')->store('materials', 'public');
            $imagePath = '/storage/' . $storedPath;
        }

        $slug = $material->name !== $validated['name']
            ? $this->generateUniqueSlug($validated['name'], $material->id)
            : $material->slug;

        $material->update([
            'category_id'               => $validated['category_id'],
            'name'                      => $validated['name'],
            'slug'                      => $slug,
            'price'                     => $validated['price'],
            'sale_unit'                 => $validated['sale_unit'],
            'spec_badge'                => $validated['spec_badge'] ?? null,
            'unit_detail'               => $validated['unit_detail'] ?? null,
            'sub_price_badge'           => $validated['sub_price_badge'] ?? null,
            'description'               => $validated['description'] ?? null,
            'image_path'                => $imagePath,
            'is_active'                 => (bool) ($validated['is_active'] ?? true),
            'availability_status'       => $validated['availability_status'],
            'stock_badge'               => $validated['stock_badge'] ?? null,
            'calculator_enabled'        => (bool) ($validated['calculator_enabled'] ?? false),
            'calculation_type'          => $validated['calculation_type'] ?? 'none',
            'coverage_per_box'          => $validated['coverage_per_box'] ?? null,
            'spread_per_liter_per_coat' => $validated['spread_per_liter_per_coat'] ?? null,
            'package_volume_liters'     => $validated['package_volume_liters'] ?? null,
            'default_coats'             => $validated['default_coats'] ?? null,
            'waste_ratio'               => $validated['waste_ratio'] ?? 0.10,
            'calculation_note'          => $validated['calculation_note'] ?? null,
        ]);

        return back()->with('success', "Produk \"{$material->name}\" berhasil diperbarui.");
    }

    /**
     * Menghapus produk material (soft delete).
     */
    public function destroy(Material $material): RedirectResponse
    {
        $name = $material->name;
        $material->delete();

        return back()->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }

    private function validateMaterial(Request $request): array
    {
        return $request->validate([
            'category_id'               => 'required|exists:categories,id',
            'name'                      => 'required|string|max:255',
            'price'                     => 'required|numeric|min:0',
            'sale_unit'                 => 'required|string|max:50',
            'spec_badge'                => 'nullable|string|max:100',
            'unit_detail'               => 'nullable|string|max:100',
            'sub_price_badge'           => 'nullable|string|max:100',
            'description'               => 'nullable|string|max:2000',
            'image_path'                => 'nullable|string|max:500',
            'image_file'                => 'nullable|image|max:2048',
            'is_active'                 => 'boolean',
            'availability_status'       => 'required|in:available,limited,preorder,unavailable',
            'stock_badge'               => 'nullable|string|max:50',
            'calculator_enabled'        => 'boolean',
            'calculation_type'          => 'nullable|in:none,ceramic,paint',
            'coverage_per_box'          => 'nullable|numeric|min:0',
            'spread_per_liter_per_coat' => 'nullable|numeric|min:0',
            'package_volume_liters'     => 'nullable|numeric|min:0',
            'default_coats'             => 'nullable|integer|min:1|max:5',
            'waste_ratio'               => 'nullable|numeric|min:0|max:0.5',
            'calculation_note'          => 'nullable|string|max:500',
        ]);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Material::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
