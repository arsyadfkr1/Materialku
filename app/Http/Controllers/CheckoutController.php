<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\CheckoutService;
use App\Services\ShippingZoneService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    protected CheckoutService $checkoutService;
    protected ShippingZoneService $shippingZoneService;

    public function __construct(CheckoutService $checkoutService, ShippingZoneService $shippingZoneService)
    {
        $this->checkoutService = $checkoutService;
        $this->shippingZoneService = $shippingZoneService;
    }

    public function index(): Response
    {
        $setting = Setting::first();

        return Inertia::render('Checkout/Index', [
            'setting' => $setting,
            'shippingConfig' => $this->shippingZoneService->getFrontendConfig(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'whatsapp' => ['required', 'string', 'min:9', 'max:20', 'regex:/^([0-9\+\s\-]+)$/'],
            'address' => 'required|string|max:500',
            'delivery_lat' => 'required|numeric|between:-90,90',
            'delivery_lng' => 'required|numeric|between:-180,180',
            'shipping_fleet' => 'nullable|string|in:pickup,engkel',
            'customer_note' => 'nullable|string|max:500',
            'idempotency_key' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.calculation_snapshot' => 'nullable|array',
        ], [
            'delivery_lat.required' => 'Silakan tentukan titik lokasi pengiriman pada peta GIS atau pilih wilayah tujuan.',
            'delivery_lng.required' => 'Silakan tentukan titik lokasi pengiriman pada peta GIS atau pilih wilayah tujuan.',
        ]);

        try {
            $result = $this->checkoutService->processCheckout(
                [
                    'customer_name' => $validated['customer_name'],
                    'whatsapp' => $validated['whatsapp'],
                    'address' => $validated['address'],
                    'delivery_lat' => (float) $validated['delivery_lat'],
                    'delivery_lng' => (float) $validated['delivery_lng'],
                    'shipping_fleet' => $validated['shipping_fleet'] ?? 'pickup',
                    'customer_note' => $validated['customer_note'] ?? null,
                    'idempotency_key' => $validated['idempotency_key'],
                ],
                $validated['items']
            );

            $order = $result['order'];
            $token = $result['tracking_token'];

            return redirect()->route('order.summary', [
                'orderCode' => $order->order_code,
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return back()->withErrors(['checkout_error' => $e->getMessage()]);
        }
    }
}
