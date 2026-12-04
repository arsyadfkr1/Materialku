<?php

namespace Tests\Unit;

use App\Services\ShippingZoneService;
use Tests\TestCase;

class ShippingZoneServiceTest extends TestCase
{
    private ShippingZoneService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ShippingZoneService();
    }

    public function test_zone_1_calculates_per_km_fee_correctly(): void
    {
        // Kedaton (-5.3800, 105.2580) ~ 3.8 km dari gudang
        $result = $this->service->calculateByCoordinates(-5.3800, 105.2580, 500000, 'pickup');

        $this->assertTrue($result['is_within_limit']);
        $this->assertEquals('zona_1', $result['zone_code']);
        $this->assertEquals('Zona 1', $result['zone_name']);
        $this->assertLessThanOrEqual(5.0, $result['distance_km']);
        $this->assertFalse($result['is_free_shipping']);
        $this->assertEquals($result['billable_km'] * 7000, $result['shipping_cost']);
    }

    public function test_zone_1_applies_free_shipping_above_threshold(): void
    {
        $result = $this->service->calculateByCoordinates(-5.3800, 105.2580, 1500000, 'pickup');

        $this->assertTrue($result['is_within_limit']);
        $this->assertTrue($result['is_free_shipping']);
        $this->assertEquals(0, $result['shipping_cost']);
    }

    public function test_zone_2_and_zone_3_per_km_classification(): void
    {
        // Kemiling (-5.3970, 105.2150) -> Zona 2 (5-15 km)
        $zone2 = $this->service->calculateByCoordinates(-5.3970, 105.2150, 500000, 'engkel');
        $this->assertTrue($zone2['is_within_limit']);
        $this->assertEquals('zona_2', $zone2['zone_code']);
        $this->assertEquals($zone2['billable_km'] * 12500, $zone2['shipping_cost']);

        // Gedong Tataan (-5.3720, 105.1250) -> Zona 3 (15-25 km)
        $zone3 = $this->service->calculateByCoordinates(-5.3720, 105.1250, 500000, 'pickup');
        $this->assertTrue($zone3['is_within_limit']);
        $this->assertEquals('zona_3', $zone3['zone_code']);
        $this->assertEquals($zone3['billable_km'] * 9500, $zone3['shipping_cost']);
    }

    public function test_location_beyond_25_km_is_marked_out_of_range(): void
    {
        // Kota Metro (-5.1130, 105.3060) > 25 km
        $result = $this->service->calculateByCoordinates(-5.1130, 105.3060, 5000000, 'pickup');

        $this->assertFalse($result['is_within_limit']);
        $this->assertEquals('out_of_range', $result['zone_code']);
        $this->assertGreaterThan(25.0, $result['distance_km']);
        $this->assertNull($result['shipping_cost']);
        $this->assertNotEmpty($result['limit_message']);
    }
}
