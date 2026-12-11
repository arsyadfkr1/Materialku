<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'MATERIALKU') }}</title>

        <!-- Favicon & Meta Description -->
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        <meta name="theme-color" content="#0F172A">
        <meta name="description" content="MATERIALKU – Platform pemesanan material bangunan, kalkulator kebutuhan keramik &amp; cat otomatis, serta peta GIS hitung ongkir per km TB. Mandiri Sejahtera Abadi Bandar Lampung.">
        <meta property="og:type" content="website">
        <meta property="og:title" content="MATERIALKU – Platform Material Bangunan &amp; Kalkulator Proyek">
        <meta property="og:description" content="Hitung kebutuhan material akurat, cek ongkir per km via peta GIS, dan pesan langsung tanpa ribet bikin akun.">

        <!-- Google Fonts: Plus Jakarta Sans & Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-slate-50 text-secondary-800">
        @inertia
    </body>
</html>
