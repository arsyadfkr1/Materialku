<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Services\ShippingZoneService;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __construct(protected ShippingZoneService $shippingZoneService)
    {
    }

    public function index(): Response
    {
        $setting = Setting::first() ?? Setting::create([
            'store_name' => 'TB. Mandiri Sejahtera Abadi',
            'store_whatsapp' => '6281234567890',
            'store_address' => 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung',
        ]);

        // Aggregate real demand per category from non-cancelled orders
        $orderStatsByCategory = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('materials', 'order_items.material_id', '=', 'materials.id')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->groupBy('materials.category_id')
            ->selectRaw('materials.category_id, COALESCE(SUM(order_items.quantity), 0) as total_ordered_qty, COUNT(DISTINCT order_items.order_id) as orders_count')
            ->get()
            ->keyBy('category_id');

        // Only return valid categories that have active materials in database, sorted by active material count & order volume
        $categories = Category::query()
            ->whereHas('materials', function ($query) {
                $query->where('is_active', true);
            })
            ->withCount(['materials as materials_count' => function ($query) {
                $query->where('is_active', true);
            }])
            ->withCount(['materials as available_materials_count' => function ($query) {
                $query->where('is_active', true)
                    ->where('availability_status', 'available');
            }])
            ->withMin(['materials as min_price' => function ($query) {
                $query->where('is_active', true);
            }], 'price')
            ->get()
            ->map(function (Category $category) use ($orderStatsByCategory) {
                $stats = $orderStatsByCategory->get($category->id);
                $category->total_ordered_qty = (int) ($stats->total_ordered_qty ?? 0);
                $category->orders_count = (int) ($stats->orders_count ?? 0);
                $category->min_price = $category->min_price !== null ? (float) $category->min_price : null;

                return $category;
            })
            ->sort(function (Category $a, Category $b) {
                return [$b->materials_count, $b->total_ordered_qty, $a->id]
                    <=> [$a->materials_count, $a->total_ordered_qty, $b->id];
            })
            ->values();

        $featuredMaterials = Material::with('category')
            ->where('is_active', true)
            ->orderByDesc('calculator_enabled')
            ->latest()
            ->get();

        // Sample materials for hero calculator
        $ceramicMaterial = Material::where('calculation_type', 'ceramic')
            ->where('is_active', true)
            ->first();

        $paintMaterial = Material::where('calculation_type', 'paint')
            ->where('is_active', true)
            ->first();

        $testimonials = Testimonial::where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();
        $testimonialsCount = Testimonial::where('is_featured', true)->count();
        $averageRating = $testimonialsCount > 0
            ? round((float) Testimonial::where('is_featured', true)->avg('rating'), 1)
            : 5.0;

        return Inertia::render('Home', [
            'setting' => $setting,
            'categories' => $categories,
            'featuredMaterials' => $featuredMaterials,
            'totalActiveMaterials' => (int) $categories->sum('materials_count'),
            'shippingConfig' => $this->shippingZoneService->getFrontendConfig(),
            'testimonials' => $testimonials,
            'testimonialsCount' => $testimonialsCount,
            'averageRating' => $averageRating,
            'heroMaterials' => [
                'ceramic' => $ceramicMaterial,
                'paint' => $paintMaterial,
            ],
        ]);
    }
}
