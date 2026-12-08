<?php

namespace Tests\Feature;

use App\Services\CheckoutQuote;
use App\Support\GstSettings;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GstQuoteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('product', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('product_title');
            $table->unsignedTinyInteger('status');
            $table->decimal('discounted_price', 12, 2);
            $table->decimal('gst_rate', 5, 2)->nullable();
        });
        Schema::create('product_details', function (Blueprint $table) {
            $table->unsignedBigInteger('product_details_id')->primary();
            $table->unsignedBigInteger('product_id');
            $table->integer('product_quantity');
            $table->unsignedBigInteger('color_id')->nullable();
        });
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('image')->nullable();
            $table->string('thumbnail')->nullable();
        });
        Schema::create('gst_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('enabled')->default(0);
            $table->decimal('rate', 5, 2)->nullable();
            $table->unsignedTinyInteger('prices_include_gst')->default(1);
            $table->unsignedBigInteger('business_state_id')->nullable();
            $table->timestamps();
        });
        DB::table('product')->insert([
            'id' => 7,
            'product_title' => 'Bike Cover',
            'status' => 1,
            'discounted_price' => 118,
            'gst_rate' => null,
        ]);
        DB::table('product_details')->insert([
            'product_details_id' => 1,
            'product_id' => 7,
            'product_quantity' => 4,
            'color_id' => null,
        ]);
        DB::table('gst_settings')->insert([
            'enabled' => 0,
            'rate' => null,
            'prices_include_gst' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        session(['shop_cart' => [7 => ['qty' => 1, 'color_id' => null]]]);
        GstSettings::forget();
    }

    public function test_checkout_hides_gst_until_the_store_rate_is_turned_on(): void
    {
        $quote = CheckoutQuote::summary();

        $this->assertSame(0.0, $quote['tax']);
        $this->assertSame('GST not configured', $quote['tax_label']);
        $this->assertSame(118.0, $quote['total']);
    }

    public function test_included_gst_is_shown_without_raising_the_total(): void
    {
        DB::table('gst_settings')->update(['enabled' => 1, 'rate' => 18, 'prices_include_gst' => 1, 'business_state_id' => 9]);
        GstSettings::forget();

        $quote = CheckoutQuote::summary(9);

        $this->assertSame(18.0, $quote['tax']);
        $this->assertSame('CGST + SGST 18% included', $quote['label'] ?? $quote['tax_label']);
        $this->assertTrue($quote['tax_included']);
        $this->assertSame(118.0, $quote['total']);
    }

    public function test_exclusive_gst_is_added_to_the_total(): void
    {
        DB::table('gst_settings')->update(['enabled' => 1, 'rate' => 18, 'prices_include_gst' => 0]);
        GstSettings::forget();

        $quote = CheckoutQuote::summary();

        $this->assertSame(21.24, $quote['tax']);
        $this->assertSame('GST 18%', $quote['tax_label']);
        $this->assertSame(139.24, $quote['total']);
    }
}
