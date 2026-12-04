<?php

namespace App\Services;

class ShippingZoneService
{
    /**
     * Hitung jarak garis lurus (Haversine) dalam satuan kilometer.
     */
    public function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }

    /**
     * Estimasi jarak tempuh rute jalan (km) dari gudang pusat toko ke titik tujuan.
     */
    public function estimateRoadDistanceKm(float $lat, float $lng): float
    {
        $store = config('shipping.store_coords');
        $roadFactor = (float) config('shipping.road_factor', 1.25);

        $straightKm = $this->haversineKm(
            (float) $store['lat'],
            (float) $store['lng'],
            $lat,
            $lng
        );

        return round(max(0.5, $straightKm * $roadFactor), 1);
    }

    /**
     * Hitung zona jarak per km, ongkos kirim per km, serta validasi batas maksimal jangkauan pemesanan.
     */
    public function calculateByCoordinates(
        float $lat,
        float $lng,
        float $materialTotal = 0,
        string $fleet = 'pickup'
    ): array {
        $fleet = in_array($fleet, ['pickup', 'engkel'], true) ? $fleet : 'pickup';
        $maxDistanceKm = (float) config('shipping.max_order_distance_km', 25.0);
        $distanceKm = $this->estimateRoadDistanceKm($lat, $lng);
        $billableKm = max(1, (int) ceil($distanceKm));

        $isWithinLimit = $distanceKm <= $maxDistanceKm;

        if (!$isWithinLimit) {
            return [
                'lat' => round($lat, 7),
                'lng' => round($lng, 7),
                'distance_km' => $distanceKm,
                'billable_km' => $billableKm,
                'zone_code' => 'out_of_range',
                'zone_name' => 'Di Luar Jangkauan',
                'zone_label' => 'Melebihi Batas Maksimal Layanan',
                'fleet' => $fleet,
                'rate_per_km' => null,
                'base_shipping_cost' => null,
                'shipping_cost' => null,
                'is_free_shipping' => false,
                'free_shipping_min_total' => null,
                'is_within_limit' => false,
                'max_order_distance_km' => $maxDistanceKm,
                'limit_message' => "Lokasi tujuan berjarak {$distanceKm} km, melebihi batas maksimal jangkauan pemesanan online ({$maxDistanceKm} km dari gudang pusat).",
            ];
        }

        $zones = config('shipping.zones', []);
        $matchedZone = $zones[count($zones) - 1];

        foreach ($zones as $zone) {
            if ($distanceKm <= (float) $zone['max_km']) {
                $matchedZone = $zone;
                break;
            }
        }

        $ratePerKm = (int) ($fleet === 'engkel'
            ? $matchedZone['rate_per_km_engkel']
            : $matchedZone['rate_per_km_pickup']);

        $minFee = (int) ($fleet === 'engkel'
            ? $matchedZone['min_fee_engkel']
            : $matchedZone['min_fee_pickup']);

        $baseShippingCost = max($minFee, $billableKm * $ratePerKm);
        $freeShippingMinTotal = (int) $matchedZone['free_shipping_min_total'];
        $isFreeShipping = $materialTotal > 0 && $materialTotal >= $freeShippingMinTotal;
        $finalShippingCost = $isFreeShipping ? 0 : $baseShippingCost;

        return [
            'lat' => round($lat, 7),
            'lng' => round($lng, 7),
            'distance_km' => $distanceKm,
            'billable_km' => $billableKm,
            'zone_code' => $matchedZone['code'],
            'zone_name' => $matchedZone['name'],
            'zone_label' => $matchedZone['label'],
            'fleet' => $fleet,
            'rate_per_km' => $ratePerKm,
            'base_shipping_cost' => $baseShippingCost,
            'shipping_cost' => $finalShippingCost,
            'is_free_shipping' => $isFreeShipping,
            'free_shipping_min_total' => $freeShippingMinTotal,
            'is_within_limit' => true,
            'max_order_distance_km' => $maxDistanceKm,
            'limit_message' => null,
        ];
    }

    /**
     * Siapkan konfigurasi lengkap untuk halaman GIS, Informasi Pengiriman, dan Checkout.
     */
    public function getFrontendConfig(): array
    {
        $districts = collect(config('shipping.districts', []))
            ->map(function (array $district) {
                $pickupCalc = $this->calculateByCoordinates($district['lat'], $district['lng'], 0, 'pickup');
                $engkelCalc = $this->calculateByCoordinates($district['lat'], $district['lng'], 0, 'engkel');

                return [
                    'slug' => $district['slug'],
                    'name' => $district['name'],
                    'lat' => $district['lat'],
                    'lng' => $district['lng'],
                    'distance_km' => $pickupCalc['distance_km'],
                    'billable_km' => $pickupCalc['billable_km'],
                    'zone_code' => $pickupCalc['zone_code'],
                    'zone_name' => $pickupCalc['zone_name'],
                    'is_within_limit' => $pickupCalc['is_within_limit'],
                    'pickup_fee' => $pickupCalc['shipping_cost'],
                    'engkel_fee' => $engkelCalc['shipping_cost'],
                    'free_shipping_min_total' => $pickupCalc['free_shipping_min_total'],
                ];
            })
            ->values()
            ->all();

        return [
            'store_coords' => config('shipping.store_coords'),
            'road_factor' => (float) config('shipping.road_factor', 1.25),
            'max_order_distance_km' => (float) config('shipping.max_order_distance_km', 25.0),
            'fleets' => config('shipping.fleets'),
            'zones' => config('shipping.zones'),
            'districts' => $districts,
        ];
    }
}
