<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reviews') || Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }
        if ($this->hasIndex()) {
            return;
        }
        $duplicates = DB::table('reviews')
            ->select('product_id')
            ->groupBy('product_id', 'user_id')
            ->havingRaw('count(*) > 1')
            ->exists();
        if ($duplicates) {
            return;
        }

        Schema::table('reviews', function (Blueprint $table) {
            $table->unique(['product_id', 'user_id'], 'reviews_product_user_unique');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('reviews') || Schema::getConnection()->getDriverName() !== 'mysql' || ! $this->hasIndex()) {
            return;
        }

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique('reviews_product_user_unique');
        });
    }

    private function hasIndex(): bool
    {
        $indexes = DB::select("SHOW INDEX FROM reviews WHERE Key_name = 'reviews_product_user_unique'");

        return $indexes !== [];
    }
};
