<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ReviewController extends BaseController
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review_title' => ['required', 'string', 'max:120'],
            'comments' => ['required', 'string', 'min:2', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data['review_title'] = trim($data['review_title']);
        $data['comments'] = trim(strip_tags($data['comments']));
        if ($data['review_title'] === '' || $data['comments'] === '') {
            return back()->withErrors(['review' => 'Enter a title and a review comment.'])->withInput();
        }
        $product = DB::table('product')->where('id', $data['product_id'])->where('status', 1)->first();
        abort_unless($product, 404);
        $userId = (int) Auth::id();
        if ($userId < 1) {
            abort(403);
        }
        if (! self::purchased($product->id, $userId)) {
            return back()->withErrors(['review' => 'You can review a product after you buy it.'])->withInput();
        }

        $imageName = $request->hasFile('image') ? $this->storeImage($request->file('image')) : null;

        try {
            DB::transaction(function () use ($data, $product, $userId, $imageName) {
                $exists = DB::table('reviews')
                    ->where('product_id', $product->id)
                    ->where('user_id', $userId)
                    ->lockForUpdate()
                    ->exists();
                if ($exists) {
                    throw new \RuntimeException('duplicate-review');
                }
                $row = [
                    'review_id' => ((int) DB::table('reviews')->max('review_id')) + 1,
                    'product_id' => $product->id,
                    'user_id' => $userId,
                    'rating' => $data['rating'],
                    'review_title' => $data['review_title'],
                    'comments' => $data['comments'],
                    'status' => 0,
                    'created_date' => now(),
                ];
                if (Schema::hasColumn('reviews', 'image')) {
                    $row['image'] = $imageName;
                }
                DB::table('reviews')->insert($row);
            });
        } catch (\RuntimeException $exception) {
            $this->deleteImage($imageName);
            if ($exception->getMessage() !== 'duplicate-review') {
                throw $exception;
            }

            return back()->withErrors(['review' => 'You have already reviewed this product.'])->withInput();
        } catch (QueryException $exception) {
            $this->deleteImage($imageName);
            if (str_contains($exception->getMessage(), 'reviews_product_user_unique')) {
                return back()->withErrors(['review' => 'You have already reviewed this product.'])->withInput();
            }
            throw $exception;
        }

        return back()->with('success', 'Review submitted and waiting for approval.');
    }

    public static function purchased(int $productId, int $userId): bool
    {
        if ($userId < 1) {
            return false;
        }

        return DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->where('order_details.product_id', $productId)
            ->where('orders.user_id', $userId)
            ->whereNull('orders.cancelled_at')
            ->exists();
    }

    private function storeImage(UploadedFile $file): string
    {
        $directory = public_path('uploads/reviews');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        $name = 'review-'.time().'-'.Str::lower(Str::random(6)).'.'.strtolower($file->extension() ?: 'jpg');
        $file->move($directory, $name);

        return $name;
    }

    private function deleteImage(?string $name): void
    {
        if (! $name) {
            return;
        }
        $path = public_path('uploads/reviews/'.basename($name));
        if (is_file($path)) {
            unlink($path);
        }
    }
}
