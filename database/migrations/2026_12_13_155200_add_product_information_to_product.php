<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product') || Schema::hasColumn('product', 'product_information')) {
            return;
        }

        Schema::table('product', function (Blueprint $table) {
            $table->text('product_information')->nullable();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('product') || ! Schema::hasColumn('product', 'product_information')) {
            return;
        }

        Schema::table('product', function (Blueprint $table) {
            $table->dropColumn('product_information');
        });
    }
};
