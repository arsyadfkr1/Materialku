<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('delivery_lat', 10, 7)->nullable()->after('address');
            $table->decimal('delivery_lng', 10, 7)->nullable()->after('delivery_lat');
            $table->decimal('distance_km', 6, 1)->nullable()->after('delivery_lng');
            $table->string('shipping_zone')->nullable()->after('distance_km');
            $table->string('shipping_fleet')->nullable()->after('shipping_zone');
            $table->decimal('shipping_cost', 12, 2)->nullable()->after('shipping_fleet');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_lat',
                'delivery_lng',
                'distance_km',
                'shipping_zone',
                'shipping_fleet',
                'shipping_cost',
            ]);
        });
    }
};
