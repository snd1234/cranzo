<?php

namespace App\Http\Requests\Admin;

use App\Support\CatalogueAssignment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $subcategory = $this->input('sub_category_id');
        $ternary = $this->input('ternary_category_id');
        $merge = [
            'sub_category_id' => $subcategory === '' ? null : $subcategory,
            'ternary_category_id' => $ternary === '' ? null : $ternary,
        ];

        if ($this->categoryKind() === 'bike') {
            $merge['sub_category_id'] = null;
            $merge['ternary_category_id'] = null;
        }

        $this->merge($merge);
    }

    public function rules(): array
    {
        $productId = $this->route('id');
        $slugRule = Rule::unique('product', 'slug');
        $redirectRule = Rule::unique('product_slug_redirects', 'slug');
        if ($productId) {
            $slugRule = $slugRule->ignore($productId);
            $redirectRule = Rule::unique('product_slug_redirects', 'slug')->where(fn ($query) => $query->where('product_id', '!=', $productId));
        }

        $rules = [
            'product_title' => 'required|string|max:255',
            'gst_rate' => 'nullable|numeric|min:0|max:100',
            'hsn_number' => ['nullable', 'string', 'max:16'],
            'slug' => ['nullable', 'string', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugRule, $redirectRule],
            'category_id' => 'required|integer|exists:category,id',
            'sub_category_id' => [
                Rule::requiredIf(fn () => $this->categoryKind() !== 'bike'),
                'nullable',
                'integer',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $kind = $this->categoryKind();
                    $subcategory = DB::table('sub_category')->where('id', $value)->first();
                    $belongs = $subcategory && (int) $subcategory->category_id === (int) $this->input('category_id');

                    if ($kind === 'bike') {
                        $fail('Bike Accessories products are not assigned a subcategory.');

                        return;
                    }

                    if ($kind === 'car') {
                        if ($belongs && CatalogueAssignment::isCarRange($subcategory->name)) {
                            return;
                        }
                        if ($this->keepsCurrentSubcategory((int) $value)) {
                            return;
                        }
                        $fail('Choose Interior or Exterior for Car Accessories.');

                        return;
                    }

                    if (! $belongs) {
                        $fail('Choose a subcategory that belongs to the selected category.');
                    }
                },
            ],
            'ternary_category_id' => [
                'nullable',
                'integer',
                Rule::exists('ternary_category', 'ternary_id')->where(fn ($query) => $query->where('sub_category_id', $this->input('sub_category_id'))),
            ],
            'sku_id' => 'required|string|max:255',
            'actual_price' => 'required|numeric|min:0|max:999999.99',
            'discounted_price' => 'required|numeric|min:0|max:999999.99',
            'description' => 'required|string',
            'product_highlights' => 'nullable|string',
            'product_information' => 'nullable|string',
            'length' => 'nullable|string|max:16',
            'width' => 'nullable|string|max:16',
            'height' => 'nullable|string|max:16',
            'm_unit' => 'nullable|string|max:32',
            'featured_item' => 'required|in:0,1',
            'cod_available' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'images' => 'nullable|array|max:6',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer',
            'quantities' => 'nullable|array',
            'quantities.*' => 'integer|min:0|max:100000',
            'quantity' => 'nullable|integer|min:0|max:100000',
        ];

        if (! $productId) {
            $rules['quantity'] = 'required|integer|min:0|max:100000';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'sub_category_id.required' => $this->categoryKind() === 'car'
                ? 'Choose Interior or Exterior for Car Accessories.'
                : 'Choose a subcategory.',
            'ternary_category_id.exists' => 'Choose a ternary category that belongs to the selected subcategory.',
        ];
    }

    private function categoryKind(): string
    {
        $name = DB::table('category')->where('id', $this->input('category_id'))->value('name');

        return CatalogueAssignment::kind($name);
    }

    private function keepsCurrentSubcategory(int $subcategoryId): bool
    {
        $productId = $this->route('id');
        if (! $productId) {
            return false;
        }

        $product = DB::table('product')->where('id', $productId)->first(['category_id', 'sub_category_id']);

        return $product
            && (int) $product->category_id === (int) $this->input('category_id')
            && (int) $product->sub_category_id === $subcategoryId;
    }
}
