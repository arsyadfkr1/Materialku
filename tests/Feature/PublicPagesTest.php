<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Material;
use App\Models\Setting;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Setting::firstOrCreate(
            ['id' => 1],
            [
                'store_name' => 'TB. Mandiri Sejahtera Abadi',
                'store_whatsapp' => '6281234567890',
                'store_address' => 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung',
            ]
        );
    }

    public function test_home_page_returns_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_catalog_page_returns_successful_response(): void
    {
        $response = $this->get('/katalog');
        $response->assertStatus(200);
    }

    public function test_catalog_page_supports_advanced_filters(): void
    {
        $response = $this->get('/katalog?price_range=under_100k&unit=sak&sort=price_asc&available_only=1');
        $response->assertStatus(200);
    }

    public function test_calculator_page_returns_successful_response(): void
    {
        $response = $this->get('/kalkulator');
        $response->assertStatus(200);
    }

    public function test_checkout_page_returns_successful_response(): void
    {
        $response = $this->get('/checkout');
        $response->assertStatus(200);
    }

    public function test_shipping_info_page_returns_successful_response(): void
    {
        $response = $this->get('/informasi-pengiriman');
        $response->assertStatus(200);
    }

    public function test_cart_page_returns_successful_response(): void
    {
        $response = $this->get('/keranjang');
        $response->assertStatus(200);
    }

    public function test_search_suggestions_api_returns_json_results(): void
    {
        $response = $this->getJson('/api/search/suggestions?q=semen');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'materials',
            'total_count'
        ]);
    }

    public function test_contact_page_returns_successful_response_with_shipping_config(): void
    {
        $response = $this->get('/hubungi-toko');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Contact/Index')
            ->has('shippingConfig.zones', 3)
            ->where('shippingConfig.max_order_distance_km', 25)
        );
    }

    public function test_shipping_calculate_api_returns_per_km_result_and_flags_out_of_range(): void
    {
        $inRange = $this->postJson('/api/shipping/calculate', [
            'lat' => -5.3800,
            'lng' => 105.2580,
            'material_total' => 500000,
            'fleet' => 'pickup',
        ]);

        $inRange->assertStatus(200)
            ->assertJson([
                'zone_code' => 'zona_1',
                'is_within_limit' => true,
            ]);

        $outOfRange = $this->postJson('/api/shipping/calculate', [
            'lat' => -5.1130,
            'lng' => 105.3060,
            'material_total' => 5000000,
            'fleet' => 'pickup',
        ]);

        $outOfRange->assertStatus(200)
            ->assertJson([
                'zone_code' => 'out_of_range',
                'is_within_limit' => false,
                'shipping_cost' => null,
            ]);
    }

    public function test_home_page_categories_reflect_valid_database_counts(): void
    {
        $activeCat = Category::create(['name' => 'Keramik Uji', 'slug' => 'keramik-uji']);
        $emptyCat = Category::create(['name' => 'Kategori Kosong', 'slug' => 'kategori-kosong']);

        Material::create([
            'category_id' => $activeCat->id,
            'name' => 'Granit Uji 60x60',
            'slug' => 'granit-uji-60x60',
            'price' => 90000,
            'sale_unit' => 'dus',
            'is_active' => true,
            'availability_status' => 'available',
        ]);

        Material::create([
            'category_id' => $emptyCat->id,
            'name' => 'Material Nonaktif',
            'slug' => 'material-nonaktif',
            'price' => 50000,
            'sale_unit' => 'pcs',
            'is_active' => false,
            'availability_status' => 'available',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('categories', 1)
            ->where('categories.0.slug', 'keramik-uji')
            ->where('categories.0.materials_count', 1)
            ->where('totalActiveMaterials', 1)
        );
    }
}
