<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Material;
use App\Models\Order;
use App\Services\CheckoutService;
use Tests\TestCase;

class CheckoutServiceTest extends TestCase
{
    private CheckoutService $checkoutService;
    private Material $material;

    protected function setUp(): void
    {
        parent::setUp();
        $this->checkoutService = new CheckoutService();

        $category = Category::firstOrCreate(['slug' => 'test-cat'], ['name' => 'Kategori Test']);
        $this->material = Material::firstOrCreate(
            ['slug' => 'material-test-resmi'],
            [
                'category_id' => $category->id,
                'name' => 'Material Uji Harga Resmi',
                'price' => 85000,
                'sale_unit' => 'dus',
                'is_active' => true,
                'availability_status' => 'available',
            ]
        );
    }

    /**
     * UAT-04: Server selalu memakai harga resmi, bukan hasil manipulasi browser
     */
    public function test_uat_04_server_enforces_official_price(): void
    {
        $customerData = [
            'customer_name' => 'Budi Santoso',
            'whatsapp' => '08123456789',
            'address' => 'Jl. Mawar No. 10',
            'idempotency_key' => 'key-test-04-' . uniqid(),
        ];

        $cartItems = [
            [
                'material_id' => $this->material->id,
                'quantity' => 2,
                // User coba manipulasi harga fiktif di client
                'price' => 1000, 
            ]
        ];

        $result = $this->checkoutService->processCheckout($customerData, $cartItems);
        $order = $result['order'];

        // Total harus 2 * 85000 = 170000, bukan 2000
        $this->assertEquals(170000, (float) $order->material_total);
        $this->assertEquals(85000, (float) $order->items->first()->price_snapshot);
    }

    /**
     * UAT-05: Checkout dua kali dengan kunci sama menghasilkan satu pesanan (idempotency)
     */
    public function test_uat_05_idempotency_prevents_duplicate_orders(): void
    {
        $customerData = [
            'customer_name' => 'Ahmad',
            'whatsapp' => '08129876543',
            'address' => 'Jl. Melati No. 5',
            'idempotency_key' => 'unique-idem-key-' . uniqid(),
        ];

        $cartItems = [
            [
                'material_id' => $this->material->id,
                'quantity' => 1,
            ]
        ];

        $firstResult = $this->checkoutService->processCheckout($customerData, $cartItems);
        $secondResult = $this->checkoutService->processCheckout($customerData, $cartItems);

        $this->assertEquals($firstResult['order']->id, $secondResult['order']->id);
        $this->assertEquals($firstResult['order']->order_code, $secondResult['order']->order_code);
        $this->assertTrue($secondResult['is_duplicate']);
    }

    public function test_checkout_computes_per_km_shipping_within_25km_limit(): void
    {
        $customerData = [
            'customer_name' => 'Rizki Pratama',
            'whatsapp' => '081234567890',
            'address' => 'Jl. Teuku Umar, Kedaton, Bandar Lampung',
            'delivery_lat' => -5.3800,
            'delivery_lng' => 105.2580,
            'shipping_fleet' => 'pickup',
            'idempotency_key' => 'key-gis-ok-' . uniqid(),
        ];

        $cartItems = [
            [
                'material_id' => $this->material->id,
                'quantity' => 2, // Rp 170.000 (< Rp 1.500.000 free shipping threshold)
            ]
        ];

        $result = $this->checkoutService->processCheckout($customerData, $cartItems);
        $order = $result['order'];

        $this->assertNotNull($order->distance_km);
        $this->assertLessThanOrEqual(25.0, $order->distance_km);
        $this->assertEquals('Zona 1', $order->shipping_zone);
        $this->assertEquals('pickup', $order->shipping_fleet);
        $this->assertGreaterThan(0, (float) $order->shipping_cost);
    }

    public function test_checkout_rejects_location_beyond_25km_order_limit(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $customerData = [
            'customer_name' => 'Andi Luar Kota',
            'whatsapp' => '081234567891',
            'address' => 'Jl. Jenderal Sudirman, Kota Metro',
            'delivery_lat' => -5.1130,
            'delivery_lng' => 105.3060,
            'shipping_fleet' => 'pickup',
            'idempotency_key' => 'key-gis-limit-' . uniqid(),
        ];

        $cartItems = [
            [
                'material_id' => $this->material->id,
                'quantity' => 5,
            ]
        ];

        $this->checkoutService->processCheckout($customerData, $cartItems);
    }

    public function test_http_checkout_blocks_out_of_range_orders(): void
    {
        $response = $this->post('/checkout', [
            'customer_name' => 'Dedi Metro',
            'whatsapp' => '081277788899',
            'address' => 'Kota Metro Pusat',
            'delivery_lat' => -5.1130,
            'delivery_lng' => 105.3060,
            'shipping_fleet' => 'pickup',
            'idempotency_key' => 'http-gis-limit-' . uniqid(),
            'items' => [
                [
                    'material_id' => $this->material->id,
                    'quantity' => 1,
                ]
            ],
        ]);

        $response->assertSessionHasErrors('checkout_error');
        $this->assertDatabaseMissing('orders', ['customer_name' => 'Dedi Metro']);
    }
}
