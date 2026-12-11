<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Material;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::firstOrCreate(
            ['email' => 'admin@materialku.com'],
            [
                'name' => 'Admin Toko Material',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Settings Toko
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'store_name' => 'TB. Mandiri Sejahtera Abadi',
                'store_whatsapp' => '6281234567890',
                'store_address' => 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung',
                'message_template' => "Halo Admin MATERIALKU, saya ingin mengonfirmasi pesanan berikut.\n\nKode: {ORDER_CODE}\nNama: {CUSTOMER_NAME}\n\nDetail material:\n{ORDER_ITEMS}\n\nEstimasi biaya material: {MATERIAL_TOTAL}\nOngkir belum termasuk.\n\nMohon konfirmasi ketersediaan, ongkir, dan cara pembayaran. Terima kasih.",
            ]
        );

        // 3. Kategori Awal (Keramik, Cat & Pelapis, Semen & Mortar, Besi & Baja, Bata & Agregat, Atap & Plafon, Alat & Pertukangan)
        $catKeramik = Category::firstOrCreate(['slug' => 'keramik'], ['name' => 'Keramik']);
        $catCat = Category::firstOrCreate(['slug' => 'cat-pelapis'], ['name' => 'Cat & Pelapis']);
        $catSemen = Category::firstOrCreate(['slug' => 'semen-mortar'], ['name' => 'Semen & Mortar']);
        $catBaja = Category::firstOrCreate(['slug' => 'besi-baja'], ['name' => 'Besi & Baja']);
        $catBata = Category::firstOrCreate(['slug' => 'bata-agregat'], ['name' => 'Bata & Agregat']);
        $catAtap = Category::firstOrCreate(['slug' => 'atap-plafon'], ['name' => 'Atap & Plafon']);
        $catAlat = Category::firstOrCreate(['slug' => 'alat-pertukangan'], ['name' => 'Alat & Pertukangan']);

        // 4. Produk Utama Sesuai PRD & Yang Sebelumnya Dicoba
        $items = [
            // 1. Keramik Granit Motif Marmer 60x60 (Sesuai UAT-01 PRD 8.1)
            [
                'category_id' => $catKeramik->id,
                'name' => 'Keramik Granit Motif Marmer 60x60',
                'slug' => 'keramik-granit-motif-marmer-60x60',
                'price' => 85000,
                'sale_unit' => 'dus',
                'spec_badge' => '1 Dus = 1.44 m²',
                'unit_detail' => 'per Dus (isi 4 pcs)',
                'sub_price_badge' => '~ Rp 59.027 / m²',
                'stock_badge' => 'Tersedia',
                'description' => 'Keramik lantai motif marmer putih mewah ukuran 60x60 cm. 1 dus isi 4 keping (1.44 m2). Tekstur polished kilap anti gores.',
                'image_path' => '/images/products/keramik_granit.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'ceramic',
                'coverage_per_box' => 1.44,
                'waste_ratio' => 0.10,
                'calculation_note' => 'Disarankan menambah cadangan 10% untuk pemotongan sudut dan cadangan renovasi.',
            ],

            // 2. Keramik Dinding Subway Glossy 10x20
            [
                'category_id' => $catKeramik->id,
                'name' => 'Keramik Dinding Subway Glossy 10x20',
                'slug' => 'keramik-dinding-dapur-subway-10x20',
                'price' => 95000,
                'sale_unit' => 'dus',
                'spec_badge' => '1 Dus = 1.00 m²',
                'unit_detail' => 'per Dus (isi 50 pcs)',
                'sub_price_badge' => 'Rp 95.000 / m²',
                'stock_badge' => 'Tersedia',
                'description' => 'Keramik dinding model subway tile bevel gloss. Cocok untuk backsplash dapur atau kamar mandi. 1 dus mengcover 1.0 m2.',
                'image_path' => '/images/products/keramik_dinding_subway.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'ceramic',
                'coverage_per_box' => 1.00,
                'waste_ratio' => 0.10,
                'calculation_note' => 'Untuk motif zig-zag / herringbone cadangan disarankan 15%.',
            ],

            // 3. Cat Tembok Interior Premium Putih 5L (Sesuai UAT-02 PRD 8.2)
            [
                'category_id' => $catCat->id,
                'name' => 'Cat Tembok Interior Premium Putih 5L',
                'slug' => 'cat-tembok-interior-premium-putih-5l',
                'price' => 150000,
                'sale_unit' => 'kaleng',
                'spec_badge' => '1 Galon = 5 L',
                'unit_detail' => 'per Kaleng (5 Liter)',
                'sub_price_badge' => '~ 25 m² (2 lapis)',
                'stock_badge' => 'Tersedia',
                'description' => 'Cat interior anti jamur, mudah dibersihkan, daya tutup optimal dengan aroma harum segar. Kemasan galon 5 Liter.',
                'image_path' => '/images/products/cat_tembok_interior.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'paint',
                'spread_per_liter_per_coat' => 10.00,
                'package_volume_liters' => 5.00,
                'default_coats' => 2,
                'waste_ratio' => 0.10,
                'calculation_note' => 'Standar pengecatan tembok baru membutuhkan 2 lapisan cat.',
            ],

            // 4. Cat Eksterior Weather Shield 20L
            [
                'category_id' => $catCat->id,
                'name' => 'Cat Eksterior Weather Shield 20L',
                'slug' => 'cat-eksterior-weather-shield-20l',
                'price' => 580000,
                'sale_unit' => 'pail',
                'spec_badge' => '1 Pail = 20 L',
                'unit_detail' => 'per Pail (20 Liter)',
                'sub_price_badge' => '~ 120 m² (2 lapis)',
                'stock_badge' => 'Tersedia',
                'description' => 'Cat pelindung cuaca luar tahan lumut, panas ekstrem, dan hujan lebat. Kemasan pail 20 Liter.',
                'image_path' => '/images/products/cat_eksterior.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'paint',
                'spread_per_liter_per_coat' => 12.00,
                'package_volume_liters' => 20.00,
                'default_coats' => 2,
                'waste_ratio' => 0.10,
                'calculation_note' => 'Pastikan dinding sudah diplester dan diaci sempurna sebelum dilapisi.',
            ],

            // 5. Semen Portland Composite (PCC) 50kg
            [
                'category_id' => $catSemen->id,
                'name' => 'Semen Portland Composite (PCC) 50kg',
                'slug' => 'semen-portland-composite-50kg',
                'price' => 68000,
                'sale_unit' => 'sak',
                'spec_badge' => '1 Sak = 50 Kg',
                'unit_detail' => 'per Sak (50kg)',
                'sub_price_badge' => 'Min. 5 sak kirim',
                'stock_badge' => 'Tersedia',
                'description' => 'Semen serbaguna berkualitas tinggi untuk plesteran, acian, dan cor beton kuat.',
                'image_path' => '/images/products/semen_portland.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 6. Besi Beton Polos 10mm SNI (12m)
            [
                'category_id' => $catBaja->id,
                'name' => 'Besi Beton Polos 10mm SNI (12m)',
                'slug' => 'besi-beton-polos-10mm-sni',
                'price' => 74000,
                'sale_unit' => 'batang',
                'spec_badge' => '1 Batang = 12 M',
                'unit_detail' => 'per Batang (12 meter)',
                'sub_price_badge' => '~ Rp 6.166 / m',
                'stock_badge' => 'Stok Menipis',
                'description' => 'Besi beton full SNI panjang standar 12 meter toleransi resmi.',
                'image_path' => '/images/products/besi_beton_polos.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 7. Keramik Lantai 40x40 Abu Rustic
            [
                'category_id' => $catKeramik->id,
                'name' => 'Keramik Lantai 40x40 Abu Rustic Anti Selip',
                'slug' => 'keramik-lantai-40x40-abu-rustic',
                'price' => 65000,
                'sale_unit' => 'dus',
                'spec_badge' => '1 Dus = 1.00 m²',
                'unit_detail' => 'per Dus (isi 6 pcs)',
                'sub_price_badge' => 'Rp 65.000 / m²',
                'stock_badge' => 'Tersedia',
                'description' => 'Keramik motif batu alam kasar anti licin untuk garasi carport, teras depan, dan area jemuran.',
                'image_path' => '/images/products/keramik_lantai.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'ceramic',
                'coverage_per_box' => 1.00,
                'waste_ratio' => 0.10,
            ],

            // 8. Mortar Perekat Bata Ringan 40kg
            [
                'category_id' => $catSemen->id,
                'name' => 'Mortar Perekat Bata Ringan / Hebel 40kg',
                'slug' => 'mortar-perekat-bata-ringan-40kg',
                'price' => 78000,
                'sale_unit' => 'sak',
                'spec_badge' => '1 Sak = 40 Kg',
                'unit_detail' => 'per Sak (40kg)',
                'sub_price_badge' => '~ 10 m² dinding',
                'stock_badge' => 'Tersedia',
                'description' => 'Lem mortar tipis 3mm berkekuatan tinggi untuk pemasangan bata hebel presisi tanpa boros pasir.',
                'image_path' => '/images/products/mortar_perekat_bata_ringan.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 9. Baja Ringan Kanal C75 0.75mm
            [
                'category_id' => $catBaja->id,
                'name' => 'Baja Ringan Truss Kanal C75 Ketebalan 0.75mm',
                'slug' => 'baja-ringan-truss-kanal-c75-075mm',
                'price' => 98000,
                'sale_unit' => 'batang',
                'spec_badge' => '1 Batang = 6 M',
                'unit_detail' => 'per Batang (6 meter)',
                'sub_price_badge' => '~ Rp 16.333 / m',
                'stock_badge' => 'Tersedia',
                'description' => 'Kanal C galvalum anti-karat untuk rangka kuda-kuda atap genteng metal atau spandek rumah.',
                'image_path' => '/images/products/baja_ringan_truss.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 10. Cat Dasar Anti Alkali Primer 20L
            [
                'category_id' => $catCat->id,
                'name' => 'Cat Dasar Alkali Resisting Primer Sealer 20L',
                'slug' => 'cat-dasar-alkali-resisting-primer-sealer-20l',
                'price' => 520000,
                'sale_unit' => 'pail',
                'spec_badge' => '1 Pail = 20 L',
                'unit_detail' => 'per Pail (20 Liter)',
                'sub_price_badge' => '~ 140 m² (1 lapis)',
                'stock_badge' => 'Tersedia',
                'description' => 'Mencegah garam alkali semen merusak warna cat akhir dan merekatkan cat baru ke acian dinding.',
                'image_path' => '/images/products/cat_dasar_alkali_resisting.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'paint',
                'spread_per_liter_per_coat' => 14.00,
                'package_volume_liters' => 20.00,
                'default_coats' => 1,
                'waste_ratio' => 0.10,
            ],

            // 11. Semen Instan Acian Halus 40kg
            [
                'category_id' => $catSemen->id,
                'name' => 'Semen Instan Acian Dinding Halus 40kg',
                'slug' => 'semen-instan-acian-dinding-halus-40kg',
                'price' => 82000,
                'sale_unit' => 'sak',
                'spec_badge' => '1 Sak = 40 Kg',
                'unit_detail' => 'per Sak (40kg)',
                'sub_price_badge' => '~ 12 m² acian',
                'stock_badge' => 'Tersedia',
                'description' => 'Hasil acian dinding halus siap cat tanpa plamir. Mencegah retak rambut dan tidak berdebu saat diamplas.',
                'image_path' => '/images/products/semen_instan_acian_dinding.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 12. Besi Beton Ulir D13 SNI (12m)
            [
                'category_id' => $catBaja->id,
                'name' => 'Besi Beton Ulir D13 SNI TS420B (Panjang 12m)',
                'slug' => 'besi-beton-ulir-d13-sni-ts420b-12m',
                'price' => 135000,
                'sale_unit' => 'batang',
                'spec_badge' => '1 Batang = 12 M',
                'unit_detail' => 'per Batang (12 meter)',
                'sub_price_badge' => '~ Rp 11.250 / m',
                'stock_badge' => 'Tersedia',
                'description' => 'Besi beton standar konstruksi tahan gempa, toleransi presisi untuk pembesian kolom dan sloof balok.',
                'image_path' => '/images/products/besi_beton_ulir.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 13. Bata Ringan Hebel AAC 10cm (1 m³)
            [
                'category_id' => $catBata->id,
                'name' => 'Bata Ringan Hebel AAC 10cm (1 m³)',
                'slug' => 'bata-ringan-hebel-aac-10cm',
                'price' => 680000,
                'sale_unit' => 'm³',
                'spec_badge' => '1 m³ = 83 pcs',
                'unit_detail' => 'per m³ (60×20×10 cm)',
                'sub_price_badge' => '~ Rp 8.192 / pcs',
                'stock_badge' => 'Tersedia',
                'description' => 'Bata ringan AAC presisi ukuran 60×20×10 cm, ringan, kedap suara, dan cepat dipasang menggunakan mortar tipis.',
                'image_path' => '/images/products/bata_ringan_hebel.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 14. Bata Merah Press Super (1.000 pcs)
            [
                'category_id' => $catBata->id,
                'name' => 'Bata Merah Press Super (1.000 pcs)',
                'slug' => 'bata-merah-press-super-1000',
                'price' => 750000,
                'sale_unit' => 'paket',
                'spec_badge' => '1 Paket = 1.000 pcs',
                'unit_detail' => 'per 1.000 buah (Press)',
                'sub_price_badge' => 'Rp 750 / buah',
                'stock_badge' => 'Tersedia',
                'description' => 'Bata merah tanah liat bakar oven press halus, padat dan kokoh untuk dinding struktural rumah tinggal.',
                'image_path' => '/images/products/bata_merah_press.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 15. Pasir Cor Bangunan Lampung (1 m³)
            [
                'category_id' => $catBata->id,
                'name' => 'Pasir Cor Bangunan Lampung (1 m³)',
                'slug' => 'pasir-cor-bangunan-1m3',
                'price' => 320000,
                'sale_unit' => 'm³',
                'spec_badge' => '1 m³ = ±1 Pickup',
                'unit_detail' => 'per Kubik (m³)',
                'sub_price_badge' => 'Pasir Cuci Bersih',
                'stock_badge' => 'Tersedia',
                'description' => 'Pasir sungai bersih minim kadar lumpur, cocok untuk pengecoran beton struktural, pasangan bata, dan plesteran.',
                'image_path' => '/images/products/pasir_cor_bangunan.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 16. Atap Spandek Zincalume 0.30mm
            [
                'category_id' => $catAtap->id,
                'name' => 'Atap Spandek Zincalume 0.30mm',
                'slug' => 'atap-spandek-zincalume-030mm',
                'price' => 58000,
                'sale_unit' => 'meter',
                'spec_badge' => 'Tebal 0.30 mm',
                'unit_detail' => 'per Meter Lari (Lebar 1m)',
                'sub_price_badge' => 'Anti Karat & Ringan',
                'stock_badge' => 'Tersedia',
                'description' => 'Atap lembaran baja lapis aluminium-seng anti karat, ringan, dan kokoh untuk kanopi, garasi, gudang, serta rumah modern.',
                'image_path' => '/images/products/atap_spandek_zincalume.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 17. Genteng Metal Pasir 2×4 Daun
            [
                'category_id' => $catAtap->id,
                'name' => 'Genteng Metal Pasir 2×4 Daun',
                'slug' => 'genteng-metal-pasir-2x4',
                'price' => 45000,
                'sale_unit' => 'lembar',
                'spec_badge' => '1 Lembar = 2×4 Daun',
                'unit_detail' => 'per Lembar (80×77 cm)',
                'sub_price_badge' => 'Redam Suara Hujan',
                'stock_badge' => 'Tersedia',
                'description' => 'Genteng metal berlapiskan butiran pasir mineral peredam suara hujan dan panas, ringan serta tahan angin kencang.',
                'image_path' => '/images/products/genteng_metal_pasir.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 18. Papan Gypsum Plafon 9mm (120×240 cm)
            [
                'category_id' => $catAtap->id,
                'name' => 'Papan Gypsum Plafon 9mm (120×240 cm)',
                'slug' => 'papan-gypsum-9mm-120x240',
                'price' => 72000,
                'sale_unit' => 'lembar',
                'spec_badge' => '1 Lembar = 2.88 m²',
                'unit_detail' => 'per Lembar (120×240 cm)',
                'sub_price_badge' => '~ Rp 25.000 / m²',
                'stock_badge' => 'Tersedia',
                'description' => 'Papan plafon dan partisi interior tebal 9mm dengan permukaan rata halus, mudah dipotong, dan rapi setelah dicat.',
                'image_path' => '/images/products/papan_gypsum_9mm.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 19. Gerobak Sorong Pasir Artco
            [
                'category_id' => $catAlat->id,
                'name' => 'Gerobak Sorong Pasir Artco',
                'slug' => 'gerobak-sorong-pasir-artco',
                'price' => 520000,
                'sale_unit' => 'unit',
                'spec_badge' => 'Kapasitas 110 Kg',
                'unit_detail' => 'per Unit (Siap Pakai)',
                'sub_price_badge' => 'Ban Hidup & Bak Tebal',
                'stock_badge' => 'Tersedia',
                'description' => 'Gerobak sorong angkut pasir, adukan semen, dan bata berbahan plat baja tebal dengan ban angin kuat untuk medan proyek.',
                'image_path' => '/images/products/gerobak_sorong_artco.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 20. Paket Roll Cat 9 Inch + Bak & Kuas
            [
                'category_id' => $catAlat->id,
                'name' => 'Paket Roll Cat 9 Inch + Bak & Kuas',
                'slug' => 'paket-roll-cat-9-inch-set',
                'price' => 55000,
                'sale_unit' => 'set',
                'spec_badge' => 'Isi 3 Item (Set)',
                'unit_detail' => 'per Set Lengkap',
                'sub_price_badge' => 'Roll 9" + Bak + Kuas 2"',
                'stock_badge' => 'Tersedia',
                'description' => 'Paket pengecatan praktis berisi kuas roll 9 inch bulu halus anti rontok, bak cat bergerigi, dan kuas sudut 2 inch.',
                'image_path' => '/images/products/paket_roll_cat_set.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 21. Meteran Tukang 5 Meter Body Karet
            [
                'category_id' => $catAlat->id,
                'name' => 'Meteran Tukang 5 Meter Body Karet',
                'slug' => 'meteran-tukang-5m-karet',
                'price' => 42000,
                'sale_unit' => 'pcs',
                'spec_badge' => 'Panjang 5 Meter',
                'unit_detail' => 'per Pcs (Anti Pecah)',
                'sub_price_badge' => 'Pengunci Otomatis',
                'stock_badge' => 'Tersedia',
                'description' => 'Meteran baja presisi skala cm dan inci berlapis casing karet tahan banting dengan tombol pengunci otomatis.',
                'image_path' => '/images/products/meteran_tukang_5m.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 22. Sendok Adukan Semen / Cetok Stainless
            [
                'category_id' => $catAlat->id,
                'name' => 'Sendok Adukan Semen / Cetok Stainless',
                'slug' => 'sendok-semen-cetok-stainless',
                'price' => 28000,
                'sale_unit' => 'pcs',
                'spec_badge' => 'Ukuran 7 Inch',
                'unit_detail' => 'per Pcs (Gagang Kayu)',
                'sub_price_badge' => 'Baja Anti Karat',
                'stock_badge' => 'Tersedia',
                'description' => 'Cetok tukang berbahan plat stainless tebal anti karat dengan gagang kayu ergonomis untuk plesteran, acian, dan pasangan bata.',
                'image_path' => '/images/products/sendok_semen_cetok.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 23. Keramik Lantai Motif Kayu 50x50 Matte
            [
                'category_id' => $catKeramik->id,
                'name' => 'Keramik Lantai Motif Kayu 50x50 Matte',
                'slug' => 'keramik-lantai-motif-kayu-50x50',
                'price' => 78000,
                'sale_unit' => 'dus',
                'spec_badge' => '1 Dus = 1.00 m²',
                'unit_detail' => 'per Dus (isi 4 pcs)',
                'sub_price_badge' => 'Rp 78.000 / m²',
                'stock_badge' => 'Tersedia',
                'description' => 'Keramik lantai motif serat kayu natural tekstur matte halus, hangat dan elegan untuk ruang tamu maupun kamar tidur.',
                'image_path' => '/images/products/keramik_motif_kayu_50x50.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'ceramic',
                'coverage_per_box' => 1.00,
                'waste_ratio' => 0.10,
                'calculation_note' => 'Disarankan menambah cadangan 10% untuk pemotongan sudut ruangan.',
            ],

            // 24. Keramik Kamar Mandi Anti Licin 25x25
            [
                'category_id' => $catKeramik->id,
                'name' => 'Keramik Kamar Mandi Anti Licin 25x25',
                'slug' => 'keramik-kamar-mandi-25x25-anti-licin',
                'price' => 62000,
                'sale_unit' => 'dus',
                'spec_badge' => '1 Dus = 1.00 m²',
                'unit_detail' => 'per Dus (isi 16 pcs)',
                'sub_price_badge' => 'Rp 62.000 / m²',
                'stock_badge' => 'Tersedia',
                'description' => 'Keramik lantai kamar mandi ukuran 25x25 cm bertekstur emboss anti selip, aman untuk area basah dan mudah dibersihkan.',
                'image_path' => '/images/products/keramik_kamar_mandi_25x25.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'ceramic',
                'coverage_per_box' => 1.00,
                'waste_ratio' => 0.10,
                'calculation_note' => 'Cocok untuk lantai kamar mandi dan area basah.',
            ],

            // 25. Cat Pelapis Anti Bocor Waterproof 4kg
            [
                'category_id' => $catCat->id,
                'name' => 'Cat Pelapis Anti Bocor Waterproof 4kg',
                'slug' => 'cat-pelapis-anti-bocor-waterproof-4kg',
                'price' => 195000,
                'sale_unit' => 'galon',
                'spec_badge' => '1 Galon = 4 Kg',
                'unit_detail' => 'per Galon (4 Kg)',
                'sub_price_badge' => '~ 16 m² (2 lapis)',
                'stock_badge' => 'Tersedia',
                'description' => 'Pelapis anti bocor elastis kedap air untuk dinding samping, dak beton, dan sambungan atap tahan cuaca ekstrem.',
                'image_path' => '/images/products/cat_anti_bocor_waterproof.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'paint',
                'spread_per_liter_per_coat' => 8.00,
                'package_volume_liters' => 4.00,
                'default_coats' => 2,
                'waste_ratio' => 0.10,
                'calculation_note' => 'Aplikasikan 2 lapis menyilang pada dak beton, talang, atau dinding rembes.',
            ],

            // 26. Cat Kayu & Besi Kilap Synthetic 1L
            [
                'category_id' => $catCat->id,
                'name' => 'Cat Kayu & Besi Kilap Synthetic 1L',
                'slug' => 'cat-kayu-besi-kilap-synthetic-1l',
                'price' => 75000,
                'sale_unit' => 'kaleng',
                'spec_badge' => '1 Kaleng = 1 L',
                'unit_detail' => 'per Kaleng (1 Liter)',
                'sub_price_badge' => '~ 10 m² (2 lapis)',
                'stock_badge' => 'Tersedia',
                'description' => 'Cat minyak synthetic kilap tinggi anti karat dan cepat kering untuk pintu kusen kayu, pagar besi, dan teralis.',
                'image_path' => '/images/products/cat_kayu_besi_synthetic.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => true,
                'calculation_type' => 'paint',
                'spread_per_liter_per_coat' => 10.00,
                'package_volume_liters' => 1.00,
                'default_coats' => 2,
                'waste_ratio' => 0.10,
                'calculation_note' => 'Encerkan dengan thinner secukupnya untuk hasil kilap merata pada kusen kayu atau pagar besi.',
            ],

            // 27. Semen Instan Plesteran Dinding 40kg
            [
                'category_id' => $catSemen->id,
                'name' => 'Semen Instan Plesteran Dinding 40kg',
                'slug' => 'semen-instan-plesteran-dinding-40kg',
                'price' => 64000,
                'sale_unit' => 'sak',
                'spec_badge' => '1 Sak = 40 Kg',
                'unit_detail' => 'per Sak (40kg)',
                'sub_price_badge' => '~ 2.5 m² (tebal 10mm)',
                'stock_badge' => 'Tersedia',
                'description' => 'Mortar instan siap pakai khusus plesteran dinding bata merah dan bata ringan, daya rekat tinggi dan minim retak rambut.',
                'image_path' => '/images/products/semen_instan_plesteran.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 28. Semen Perekat Keramik & Granit 25kg
            [
                'category_id' => $catSemen->id,
                'name' => 'Semen Perekat Keramik & Granit 25kg',
                'slug' => 'semen-perekat-keramik-granit-25kg',
                'price' => 95000,
                'sale_unit' => 'sak',
                'spec_badge' => '1 Sak = 25 Kg',
                'unit_detail' => 'per Sak (25kg)',
                'sub_price_badge' => '~ 5 m² keramik',
                'stock_badge' => 'Tersedia',
                'description' => 'Semen mortar perekat khusus keramik dan granit homogeneous tile agar menempel kuat dan mencegah keramik kopong atau terangkat.',
                'image_path' => '/images/products/semen_perekat_keramik.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 29. Reng Baja Ringan Galvalum 0.45mm (6m)
            [
                'category_id' => $catBaja->id,
                'name' => 'Reng Baja Ringan Galvalum 0.45mm (6m)',
                'slug' => 'reng-baja-ringan-galvalum-045mm',
                'price' => 46000,
                'sale_unit' => 'batang',
                'spec_badge' => '1 Batang = 6 M',
                'unit_detail' => 'per Batang (6 meter)',
                'sub_price_badge' => '~ Rp 7.666 / m',
                'stock_badge' => 'Tersedia',
                'description' => 'Reng baja ringan profil asimetris lapis aluminium-seng anti karat sebagai dudukan genteng metal maupun atap spandek.',
                'image_path' => '/images/products/reng_baja_ringan.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 30. Besi Hollow Galvanis 4x4 cm (6m)
            [
                'category_id' => $catBaja->id,
                'name' => 'Besi Hollow Galvanis 4x4 cm (6m)',
                'slug' => 'besi-hollow-galvanis-4x4-6m',
                'price' => 115000,
                'sale_unit' => 'batang',
                'spec_badge' => '1 Batang = 6 M',
                'unit_detail' => 'per Batang (4×4 cm)',
                'sub_price_badge' => 'Anti Karat & Kokoh',
                'stock_badge' => 'Tersedia',
                'description' => 'Pipa kotak besi hollow galvanis ukuran 4x4 cm anti karat, presisi dan kuat untuk rangka plafon, kanopi, dan pagar minimalis.',
                'image_path' => '/images/products/besi_hollow_galvanis.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 31. Batu Split / Koral Cor 1-2 cm (1 m³)
            [
                'category_id' => $catBata->id,
                'name' => 'Batu Split / Koral Cor 1-2 cm (1 m³)',
                'slug' => 'batu-split-koral-cor-1m3',
                'price' => 340000,
                'sale_unit' => 'm³',
                'spec_badge' => '1 m³ = ±1 Pickup',
                'unit_detail' => 'per Kubik (m³)',
                'sub_price_badge' => 'Ukuran 1–2 cm Cor',
                'stock_badge' => 'Tersedia',
                'description' => 'Batu pecah split ukuran seragam 1–2 cm bersih untuk campuran adukan beton struktural dak, sloof, kolom, dan pondasi.',
                'image_path' => '/images/products/batu_split_cor.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 32. Batako Press Semen Standar (100 pcs)
            [
                'category_id' => $catBata->id,
                'name' => 'Batako Press Semen Standar (100 pcs)',
                'slug' => 'batako-press-semen-100pcs',
                'price' => 360000,
                'sale_unit' => 'paket',
                'spec_badge' => '100 Pcs = ±8 m²',
                'unit_detail' => 'per 100 Pcs (40×20×10)',
                'sub_price_badge' => 'Rp 3.600 / pcs',
                'stock_badge' => 'Tersedia',
                'description' => 'Batako press mesin berbahan pasir semen padat dan presisi untuk pengerjaan dinding pagar, gudang, dan bangunan ekonomis.',
                'image_path' => '/images/products/batako_press_semen.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 33. Plafon PVC Motif Kayu 4 Meter
            [
                'category_id' => $catAtap->id,
                'name' => 'Plafon PVC Motif Kayu 4 Meter',
                'slug' => 'plafon-pvc-motif-kayu-4m',
                'price' => 52000,
                'sale_unit' => 'lembar',
                'spec_badge' => '20 cm × 4 Meter',
                'unit_detail' => 'per Lembar (0.80 m²)',
                'sub_price_badge' => 'Anti Air & Rayap',
                'stock_badge' => 'Tersedia',
                'description' => 'Lembaran plafon PVC motif urat kayu modern tahan air, anti rayap, ringan, dan tidak perlu pengecatan ulang.',
                'image_path' => '/images/products/plafon_pvc_motif_kayu.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 34. Nok / Bubungan Genteng Metal Pasir
            [
                'category_id' => $catAtap->id,
                'name' => 'Nok / Bubungan Genteng Metal Pasir',
                'slug' => 'nok-bubungan-genteng-metal-pasir',
                'price' => 38000,
                'sale_unit' => 'pcs',
                'spec_badge' => 'Panjang 80 cm',
                'unit_detail' => 'per Pcs (Tipe C)',
                'sub_price_badge' => 'Lapis Pasir Anti Bocor',
                'stock_badge' => 'Tersedia',
                'description' => 'Penutup puncak bubungan atap genteng metal berlapiskan pasir mineral warna hitam arang untuk mencegah kebocoran celah atap.',
                'image_path' => '/images/products/nok_bubungan_metal.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],

            // 35. Waterpass Aluminium Magnet 60 cm
            [
                'category_id' => $catAlat->id,
                'name' => 'Waterpass Aluminium Magnet 60 cm',
                'slug' => 'waterpass-aluminium-magnet-60cm',
                'price' => 78000,
                'sale_unit' => 'pcs',
                'spec_badge' => 'Panjang 60 cm',
                'unit_detail' => 'per Pcs (3 Tabung Air)',
                'sub_price_badge' => 'Presisi & Magnetik',
                'stock_badge' => 'Tersedia',
                'description' => 'Alat ukur kerataan rangka aluminium tebal 60 cm dengan alas magnet dan 3 tabung gelembung presisi (horizontal, vertikal, 45°).',
                'image_path' => '/images/products/waterpass_aluminium_60cm.jpg',
                'is_active' => true,
                'availability_status' => 'available',
                'calculator_enabled' => false,
            ],
        ];

        foreach ($items as $item) {
            Material::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // 5. Pesanan Sampel (Menunggu, Diproses, Dikirim, Selesai, Dibatalkan)
        $this->call(SampleOrderSeeder::class);

        // 6. Testimoni Awal (Jika tabel masih kosong)
        if (Testimonial::count() === 0) {
            Testimonial::insert([
                [
                    'order_id' => null,
                    'customer_name' => 'Bambang S.',
                    'customer_role' => 'Mandor Renovasi Rumah Tinggal',
                    'rating' => 5,
                    'comment' => 'Kalkulator waste 10%-nya akurat. Pasang keramik ruang tamu 60 m² pas tanpa sisa berlebih ataupun kurang saat dikerjakan tukang.',
                    'is_featured' => true,
                    'created_at' => now()->subDays(5),
                    'updated_at' => now()->subDays(5),
                ],
                [
                    'order_id' => null,
                    'customer_name' => 'Rizki Anugrah',
                    'customer_role' => 'Pemilik Rumah (Renovasi Mandiri)',
                    'rating' => 5,
                    'comment' => 'Belanja material jadi cepat karena tidak perlu daftar akun. Ongkir per kilometer langsung terlihat di peta saat checkout.',
                    'is_featured' => true,
                    'created_at' => now()->subDays(3),
                    'updated_at' => now()->subDays(3),
                ],
                [
                    'order_id' => null,
                    'customer_name' => 'Hendra Wijaya',
                    'customer_role' => 'Kontraktor Sipil CV. Bangun Jaya',
                    'rating' => 5,
                    'comment' => 'Pengiriman semen dan besi kami jadwalkan pagi pukul 09.00 WIB selalu tiba tepat waktu dengan nota fisik lengkap.',
                    'is_featured' => true,
                    'created_at' => now()->subDay(),
                    'updated_at' => now()->subDay(),
                ],
            ]);
        }
    }
}
