<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gst_settings')) {
            Schema::drop('gst_settings');
        }

        Cache::forget('gst_settings.row');

        if (! Schema::hasTable('product')) {
            return;
        }

        Schema::table('product', function (Blueprint $table) {
            if (! Schema::hasColumn('product', 'gst_number')) {
                $table->string('gst_number', 32)->nullable();
            }
            if (! Schema::hasColumn('product', 'hsn_number')) {
                $table->string('hsn_number', 16)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('product')) {
            return;
        }

        Schema::table('product', function (Blueprint $table) {
            if (Schema::hasColumn('product', 'hsn_number')) {
                $table->dropColumn('hsn_number');
            }
            if (Schema::hasColumn('product', 'gst_number')) {
                $table->dropColumn('gst_number');
            }
        });
    }
};
