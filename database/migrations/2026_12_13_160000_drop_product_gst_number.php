<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('product') && Schema::hasColumn('product', 'gst_number')) {
            Schema::table('product', function (Blueprint $table) {
                $table->dropColumn('gst_number');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('product') && ! Schema::hasColumn('product', 'gst_number')) {
            Schema::table('product', function (Blueprint $table) {
                $table->string('gst_number', 32)->nullable();
            });
        }
    }
};
