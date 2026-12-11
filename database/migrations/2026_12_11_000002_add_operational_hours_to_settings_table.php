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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('weekday_hours')->default('07.30 – 17.00 WIB')->after('store_address');
            $table->string('sunday_hours')->default('08.00 – 14.00 WIB')->after('weekday_hours');
            $table->string('holiday_note')->nullable()->after('sunday_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'weekday_hours',
                'sunday_hours',
                'holiday_note',
            ]);
        });
    }
};
