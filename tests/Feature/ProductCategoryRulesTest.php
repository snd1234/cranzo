<?php

namespace Tests\Feature;

use App\Http\Requests\Admin\ProductRequest;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ProductCategoryRulesTest extends TestCase
{
    use RefreshDatabase;

    private int $carId;

    private int $bikeId;

    private int $interiorId;

    private int $exteriorId;

    private int $helmetId;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('category', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('sub_category', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('name');
        });
        Schema::create('ternary_category', function (Blueprint $table) {
            $table->unsignedBigInteger('ternary_id')->primary();
            $table->unsignedBigInteger('sub_category_id');
        });
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sub_category_id')->nullable();
            $table->string('slug')->nullable();
            $table->string('product_title')->nullable();
        });
        Schema::create('product_slug_redirects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('slug');
        });

        $this->carId = DB::table('category')->insertGetId(['name' => 'Car Accessories']);
        $this->bikeId = DB::table('category')->insertGetId(['name' => 'Bike Accessories']);
        $this->interiorId = DB::table('sub_category')->insertGetId(['category_id' => $this->carId, 'name' => 'Interior']);
        $this->exteriorId = DB::table('sub_category')->insertGetId(['category_id' => $this->carId, 'name' => 'Exterior']);
        $this->helmetId = DB::table('sub_category')->insertGetId(['category_id' => $this->bikeId, 'name' => 'Helmet']);
    }

    public function test_car_products_require_interior_or_exterior(): void
    {
        $interior = $this->validate($this->payload($this->carId, $this->interiorId));
        $exterior = $this->validate($this->payload($this->carId, $this->exteriorId, 'exterior-mat'));

        $this->assertSame($this->interiorId, (int) $interior['sub_category_id']);
        $this->assertSame($this->exteriorId, (int) $exterior['sub_category_id']);

        try {
            $this->validate($this->payload($this->carId, null, 'missing-range'));
            $this->fail('A car product without a subcategory was accepted.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Choose Interior or Exterior for Car Accessories.',
                $exception->errors()['sub_category_id'][0]
            );
        }

        try {
            $this->validate($this->payload($this->carId, $this->helmetId, 'wrong-range'));
            $this->fail('A car product accepted a bike subcategory.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('sub_category_id', $exception->errors());
        }
    }

    public function test_bike_products_are_saved_without_a_subcategory(): void
    {
        $created = $this->validate($this->payload($this->bikeId, null, 'bike-cover'));
        $ignored = $this->validate($this->payload($this->bikeId, $this->helmetId, 'bike-horn'));

        $this->assertNull($created['sub_category_id']);
        $this->assertNull($ignored['sub_category_id']);
        $this->assertNull($ignored['ternary_category_id']);
    }

    public function test_editing_keeps_an_existing_subcategory_until_the_category_changes(): void
    {
        $productId = DB::table('product')->insertGetId([
            'category_id' => $this->carId,
            'sub_category_id' => 999,
            'slug' => 'older-cover',
            'product_title' => 'Older cover',
        ]);

        $kept = $this->validate($this->payload($this->carId, 999, 'older-cover'), $productId);
        $moved = $this->validate($this->payload($this->bikeId, 999, 'older-cover'), $productId);

        $this->assertSame(999, (int) $kept['sub_category_id']);
        $this->assertNull($moved['sub_category_id']);
    }

    private function payload(int $categoryId, ?int $subcategoryId, string $slug = 'floor-mat'): array
    {
        return [
            'product_title' => 'Floor mat',
            'slug' => $slug,
            'category_id' => $categoryId,
            'sub_category_id' => $subcategoryId,
            'sku_id' => 'SKU-'.$slug,
            'actual_price' => 100,
            'discounted_price' => 80,
            'description' => 'A product description.',
            'featured_item' => 0,
            'cod_available' => 1,
            'status' => 1,
            'quantity' => 4,
        ];
    }

    private function validate(array $payload, ?int $productId = null): array
    {
        $request = ProductRequest::create('/product', 'POST', $payload);
        $request->setContainer(app())->setRedirector(app('redirect'));
        if ($productId) {
            $route = new Route(['POST'], '/update-product/{id}', []);
            $route->bind($request);
            $route->setParameter('id', $productId);
            $request->setRouteResolver(fn () => $route);
        }
        $request->validateResolved();

        return $request->validated();
    }
}
