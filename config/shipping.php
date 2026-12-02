<?php

return [
    'store_coords' => [
        'lat' => -5.3850,
        'lng' => 105.2850,
    ],

    // Faktor koreksi jarak jalan raya terhadap jarak garis lurus (estimasi jarak tempuh per km)
    'road_factor' => 1.25,

    // Batasan maksimal jangkauan pemesanan online (km)
    'max_order_distance_km' => 25.0,

    'fleets' => [
        'pickup' => [
            'key' => 'pickup',
            'name' => 'Pickup Bak Terbuka',
            'capacity' => 'Maks. 1.5 Ton',
            'access' => 'Jalan minimal 2.5 meter',
        ],
        'engkel' => [
            'key' => 'engkel',
            'name' => 'Truk Engkel 4 Roda',
            'capacity' => 'Maks. 4 Ton',
            'access' => 'Jalan minimal 3.5 meter',
        ],
    ],

    // Zona jarak per kilometer (tanpa sistem radius lingkaran)
    'zones' => [
        [
            'code' => 'zona_1',
            'name' => 'Zona 1',
            'label' => 'Dalam Kota Pusat',
            'min_km' => 0,
            'max_km' => 5,
            'rate_per_km_pickup' => 7000,
            'rate_per_km_engkel' => 11000,
            'min_fee_pickup' => 15000,
            'min_fee_engkel' => 25000,
            'free_shipping_min_total' => 1500000,
            'color' => '#16A34A',
            'coverage' => 'Way Halim, Sukarame, Kedaton, Kedamaian, Tanjung Karang / Enggal',
            // Poligon koridor wilayah dalam kota (bukan lingkaran radius)
            'polygon' => [
                [-5.362, 105.252],
                [-5.356, 105.285],
                [-5.364, 105.312],
                [-5.392, 105.315],
                [-5.420, 105.292],
                [-5.424, 105.254],
                [-5.400, 105.242],
                [-5.374, 105.244],
            ],
        ],
        [
            'code' => 'zona_2',
            'name' => 'Zona 2',
            'label' => 'Kota & Penyangga Dekat',
            'min_km' => 5,
            'max_km' => 15,
            'rate_per_km_pickup' => 8000,
            'rate_per_km_engkel' => 12500,
            'min_fee_pickup' => 40000,
            'min_fee_engkel' => 65000,
            'free_shipping_min_total' => 2500000,
            'color' => '#D9531E',
            'coverage' => 'Jati Agung (ITERA), Rajabasa, Teluk Betung, Kemiling, Panjang',
            'polygon' => [
                [-5.325, 105.225],
                [-5.318, 105.295],
                [-5.332, 105.355],
                [-5.388, 105.372],
                [-5.468, 105.348],
                [-5.478, 105.275],
                [-5.458, 105.218],
                [-5.405, 105.198],
                [-5.355, 105.205],
            ],
        ],
        [
            'code' => 'zona_3',
            'name' => 'Zona 3',
            'label' => 'Penyangga Terluar (Batas Maksimal)',
            'min_km' => 15,
            'max_km' => 25,
            'rate_per_km_pickup' => 9500,
            'rate_per_km_engkel' => 14500,
            'min_fee_pickup' => 120000,
            'min_fee_engkel' => 185000,
            'free_shipping_min_total' => 4000000,
            'color' => '#0284C7',
            'coverage' => 'Natar, Tanjung Bintang, Gedong Tataan, Katibung (Maks. 25 km)',
            'polygon' => [
                [-5.265, 105.165],
                [-5.258, 105.290],
                [-5.310, 105.425],
                [-5.415, 105.485],
                [-5.525, 105.415],
                [-5.528, 105.245],
                [-5.455, 105.135],
                [-5.365, 105.105],
                [-5.295, 105.125],
            ],
        ],
    ],

    // Referensi titik kecamatan / wilayah pengiriman di peta GIS
    'districts' => [
        ['slug' => 'way-halim', 'name' => 'Way Halim (Bandar Lampung)', 'lat' => -5.3880, 'lng' => 105.2760],
        ['slug' => 'sukarame', 'name' => 'Sukarame / Korpri (Bandar Lampung)', 'lat' => -5.3790, 'lng' => 105.3020],
        ['slug' => 'kedaton', 'name' => 'Kedaton (Bandar Lampung)', 'lat' => -5.3800, 'lng' => 105.2580],
        ['slug' => 'kedamaian', 'name' => 'Kedamaian (Bandar Lampung)', 'lat' => -5.4110, 'lng' => 105.2770],
        ['slug' => 'tanjung-karang', 'name' => 'Tanjung Karang / Enggal (Bandar Lampung)', 'lat' => -5.4120, 'lng' => 105.2620],
        ['slug' => 'jati-agung', 'name' => 'Jati Agung / ITERA (Lampung Selatan)', 'lat' => -5.3580, 'lng' => 105.3140],
        ['slug' => 'rajabasa', 'name' => 'Rajabasa / Unila (Bandar Lampung)', 'lat' => -5.3630, 'lng' => 105.2430],
        ['slug' => 'teluk-betung', 'name' => 'Teluk Betung / Garuntang (Bandar Lampung)', 'lat' => -5.4460, 'lng' => 105.2650],
        ['slug' => 'kemiling', 'name' => 'Kemiling / Langkapura (Bandar Lampung)', 'lat' => -5.3970, 'lng' => 105.2150],
        ['slug' => 'panjang', 'name' => 'Panjang (Bandar Lampung)', 'lat' => -5.4680, 'lng' => 105.3180],
        ['slug' => 'natar', 'name' => 'Natar (Lampung Selatan)', 'lat' => -5.3120, 'lng' => 105.1950],
        ['slug' => 'tanjung-bintang', 'name' => 'Tanjung Bintang (Lampung Selatan)', 'lat' => -5.4180, 'lng' => 105.4250],
        ['slug' => 'gedong-tataan', 'name' => 'Gedong Tataan (Pesawaran)', 'lat' => -5.3720, 'lng' => 105.1250],
        ['slug' => 'pringsewu', 'name' => 'Pringsewu (Di Luar Jangkauan)', 'lat' => -5.3580, 'lng' => 105.0750],
        ['slug' => 'metro', 'name' => 'Kota Metro (Di Luar Jangkauan)', 'lat' => -5.1130, 'lng' => 105.3060],
    ],
];
