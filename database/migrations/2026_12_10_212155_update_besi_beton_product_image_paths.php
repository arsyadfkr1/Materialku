<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('materials')
            ->where('slug', 'besi-beton-polos-10mm-sni')
            ->where('image_path', '/images/products/besi_beton.jpg')
            ->update(['image_path' => '/images/products/besi_beton_polos.jpg']);

        DB::table('materials')
            ->where('slug', 'besi-beton-ulir-d13-sni-ts420b-12m')
            ->where('image_path', '/images/products/besi_beton.jpg')
            ->update(['image_path' => '/images/products/besi_beton_ulir.jpg']);
    }

    public function down(): void
    {
        DB::table('materials')
            ->where('slug', 'besi-beton-polos-10mm-sni')
            ->where('image_path', '/images/products/besi_beton_polos.jpg')
            ->update(['image_path' => '/images/products/besi_beton.jpg']);

        DB::table('materials')
            ->where('slug', 'besi-beton-ulir-d13-sni-ts420b-12m')
            ->where('image_path', '/images/products/besi_beton_ulir.jpg')
            ->update(['image_path' => '/images/products/besi_beton.jpg']);
    }
};
