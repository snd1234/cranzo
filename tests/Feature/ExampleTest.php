<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedStorefrontTables();
    }

    public function test_the_home_page_renders_with_storefront_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Featured products');
        $response->assertSee('Categories');
        $response->assertSee('Cranzo Bike Body Cover');
    }

    public function test_products_page_uses_real_product_columns(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('Cranzo Bike Body Cover');
    }

    public function test_product_detail_page_can_render_without_slug_column(): void
    {
        $response = $this->get('/product-detail/1');

        $response->assertStatus(200);
        $response->assertSee('Cranzo Bike Body Cover');
    }

    public function test_contact_form_endpoint_persists_submission(): void
    {
        $response = $this->from('/contact-us')->post('/contact-us', [
            'full_name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'message' => 'Hello there',
        ]);

        $response->assertRedirect('/contact-us');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_us', [
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);
    }

    public function test_newsletter_form_endpoint_persists_submission(): void
    {
        $response = $this->postJson('/newsletter', [
            'email' => 'jane@example.com',
            'consent' => '1',
        ]);

        $response->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'jane@example.com',
            'status' => 1,
        ]);
    }

    private function seedStorefrontTables(): void
    {
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product');
        Schema::dropIfExists('sub_category');
        Schema::dropIfExists('category');
        Schema::dropIfExists('contact_us');

        Schema::create('category', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('sub_category', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sub_category_id');
            $table->string('product_title');
            $table->text('description')->nullable();
            $table->string('sku_id')->nullable();
            $table->decimal('actual_price', 12, 2)->default(0);
            $table->decimal('discounted_price', 12, 2)->default(0);
            $table->tinyInteger('featured_item')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id('image_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_details_id')->nullable();
            $table->string('image')->nullable();
            $table->string('thumbnail')->nullable();
            $table->timestamp('created_date')->nullable();
        });

        if (! Schema::hasTable('contact_us')) {
            Schema::create('contact_us', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('phone')->nullable();
                $table->string('subject')->nullable();
                $table->text('message')->nullable();
                $table->string('ip_address')->nullable();
                $table->timestamps();
            });
        }

        $categoryId = DB::table('category')->insertGetId([
            'name' => 'Bike Accessories',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $subcategoryId = DB::table('sub_category')->insertGetId([
            'category_id' => $categoryId,
            'name' => 'Bike Cover',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $productId = DB::table('product')->insertGetId([
            'category_id' => $categoryId,
            'sub_category_id' => $subcategoryId,
            'product_title' => 'Cranzo Bike Body Cover',
            'description' => 'A durable cover for bikes.',
            'sku_id' => 'BB001',
            'actual_price' => 500,
            'discounted_price' => 349,
            'featured_item' => 1,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('product_images')->insert([
            'product_id' => $productId,
            'product_details_id' => 1,
            'image' => 'sample.jpg',
            'thumbnail' => 'sample.jpg',
            'created_date' => now(),
        ]);
    }
}
