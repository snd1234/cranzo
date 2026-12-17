<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product') || ! Schema::hasColumn('product', 'sub_category_id')) {
            return;
        }

        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE product MODIFY sub_category_id INT NULL');
    }

    public function down(): void
    {
        if (! Schema::hasTable('product') || ! Schema::hasColumn('product', 'sub_category_id')) {
            return;
        }

        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        if (DB::table('product')->whereNull('sub_category_id')->exists()) {
            return;
        }

        DB::statement('ALTER TABLE product MODIFY sub_category_id INT NOT NULL');
    }
};
