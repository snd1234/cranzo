<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\ContentCategory
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Product extends Model
{
    use HasFactory;

    /**
     * Table associated with the model.
     *
     * @var string
     */
    protected $table = 'product';

    /**
     * Primary key.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'int';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * Mass assignable attributes.
     *
     * @var array
     */
    protected $fillable = [
        'category_id',
        'sub_category_id',
        'ternary_category_id',
        'product_title',
        'slug',
        'description',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'product_highlights',
        'product_information',
        'sku_id',
        'actual_price',
        'discounted_price',
        'discount_rate',
        'gst_rate',
        'hsn_number',
        'length',
        'width',
        'height',
        'm_unit',
        'featured_item',
        'cod_available',
        'status',
        'created_at',
        'updated_at',
        'created_by',
    ];

    /**
     * Attribute casting.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'actual_price' => 'decimal:2',
        'discounted_price' => 'decimal:2',
    ];

    /**
     * Relationship with ProductCategory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function Category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

     public function SubCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id');
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(ProductDetail::class, 'product_id', 'id');
    }

}