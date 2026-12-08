<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('gst_settings')) {
            Schema::create('gst_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedTinyInteger('enabled')->default(0);
                $table->decimal('rate', 5, 2)->nullable();
                $table->unsignedTinyInteger('prices_include_gst')->default(1);
                $table->unsignedBigInteger('business_state_id')->nullable();
                $table->timestamps();
            });
        }

        if (DB::table('gst_settings')->count() === 0) {
            DB::table('gst_settings')->insert([
                'enabled' => 0,
                'rate' => null,
                'prices_include_gst' => 1,
                'business_state_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gst_settings');
    }
};
