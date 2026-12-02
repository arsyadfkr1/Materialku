<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\ShippingZoneService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShippingInfoController extends Controller
{
    public function __construct(protected ShippingZoneService $shippingZoneService)
    {
    }

    /**
     * Menampilkan halaman lengkap informasi pengiriman, peta zona per km, tarif ongkir, armada toko, dan FAQ.
     */
    public function index(): Response
    {
        $setting = Setting::firstOrCreate(
            ['id' => 1],
            [
                'store_name' => 'TB. Mandiri Sejahtera Abadi',
                'store_whatsapp' => '6281234567890',
                'store_address' => 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung',
            ]
        );

        return Inertia::render('Shipping/Index', [
            'setting' => $setting,
            'shippingConfig' => $this->shippingZoneService->getFrontendConfig(),
        ]);
    }

    /**
     * API menghitung jarak per km, zona pengiriman, tarif ongkir, dan cek batas maksimal jangkauan pemesanan.
     */
    public function calculate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'material_total' => 'nullable|numeric|min:0',
            'fleet' => 'nullable|string|in:pickup,engkel',
        ]);

        $result = $this->shippingZoneService->calculateByCoordinates(
            (float) $validated['lat'],
            (float) $validated['lng'],
            (float) ($validated['material_total'] ?? 0),
            $validated['fleet'] ?? 'pickup'
        );

        return response()->json($result);
    }
}
