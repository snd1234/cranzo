<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\CmsPage;
use App\Models\Faq;
use App\Support\CataloguePath;
use App\Support\CmsPages;
use App\Services\Notifier;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeController extends BaseController
{
    public function index()
    {
        $featured = DB::table('product')
            ->where('status', 1)
            ->where('featured_item', 1)
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $this->attachProductImages($featured);

        $banners = Schema::hasTable('banners')
            ? Banner::query()->where('status', 1)->orderBy('sort_order')->orderBy('id')->limit(5)->get()
            : collect();

        return view('index', compact('featured', 'banners'));
    }

    public function aboutUs()
    {
        return $this->page('about-us');
    }

    public function ourPartners()
    {
        $partners = [];

        if (Schema::hasTable('partners')) {
            $partners = DB::table('partners')
                ->where('status', 1)
                ->orderBy('sort_order')
                ->get();
        }

        return view('our_partners', compact('partners'));
    }

    public function events()
    {
        $events = DB::table('blogs')
            ->where('status', 1)
            ->where('type', 4)
            ->orderByDesc('created_at')
            ->get();

        return view('events', compact('events'));
    }

    public function newsRoom()
    {
        $latestnews = DB::table('blogs')
            ->where('status', 1)
            ->where('type', 2)
            ->orderByDesc('created_at')
            ->get();

        return view('news_room', compact('latestnews'));
    }

    public function contactUs()
    {
        return $this->page('contact-us');
    }

    public function page(string $slug)
    {
        if ($slug === 'cancellation-policy') {
            abort(404);
        }

        if (request()->routeIs('cms.page') && in_array($slug, CmsPages::FIXED, true)) {
            return redirect(CmsPages::url($slug), 301);
        }

        $page = CmsPage::query()->where('slug', $slug)->where('status', 1)->firstOrFail();
        Seo::forCms($page);

        if ($slug === 'faq') {
            Seo::share([
                'title' => 'FAQ | Cranzo',
                'description' => 'Answers about Cranzo, choosing a car or bike accessory, checkout, delivery, and contacting the shop.',
                'canonical' => url('/faq'),
            ]);
            $faqs = Faq::query()->where('status', 1)->orderBy('sort_order')->orderBy('id')->get();

            return view('faq', compact('page', 'faqs'));
        }

        if ($slug === 'contact-us') {
            Seo::share([
                'title' => 'Contact Cranzo',
                'description' => 'Contact Cranzo on +91 88009 23571 or support@cranzo.co.in for product questions and orders. GSTIN 07AAYFM4676L1Z9.',
                'canonical' => url('/contact-us'),
            ]);

            return view('contact_us', compact('page'));
        }

        if ($slug === 'about-us') {
            Seo::share([
                'title' => 'About Cranzo | Car and Bike Accessories',
                'description' => 'Cranzo, a brand of Monit Enterprises, offers car and bike accessories across India. Monit Enterprises began in 2016. Cranzo launched in 2021.',
                'canonical' => url('/about-us'),
            ]);

            return view('about', compact('page'));
        }

        if ($slug === 'privacy-policy') {
            Seo::share([
                'title' => 'Privacy Policy | Cranzo',
                'description' => 'How Cranzo, a brand of Monit Enterprises, collects, uses, and protects personal information when you shop at cranzo.co.in.',
                'canonical' => url('/privacy-policy'),
            ]);

            return view('privacy', compact('page'));
        }

        if ($slug === 'terms-conditions') {
            Seo::share([
                'title' => 'Terms & Conditions | Cranzo',
                'description' => 'Terms for browsing and buying car and bike accessories from Cranzo, a brand of Monit Enterprises, at cranzo.co.in.',
                'canonical' => url('/terms-conditions'),
            ]);

            return view('terms', compact('page'));
        }

        if ($slug === 'returns-exchange') {
            Seo::share([
                'title' => 'Returns & Exchange | Cranzo',
                'description' => 'Cranzo offers a 7-day return and exchange policy from the day you receive the product. Contact support@cranzo.co.in with your order number.',
                'canonical' => url('/returns-exchange'),
            ]);

            return view('returns', compact('page'));
        }

        if ($slug === 'shipping-delivery') {
            Seo::share([
                'title' => 'Shipping & Delivery | Cranzo',
                'description' => 'Cranzo delivers car and bike accessories across India. Delivery time depends on your address and the courier. Shipping charges, if any, are shown at checkout.',
                'canonical' => url('/shipping-delivery'),
            ]);

            return view('shipping', compact('page'));
        }

        if (in_array($slug, ['terms-of-use', 'disclaimer'], true)) {
            return view('info_page', compact('page'));
        }

        return view('cms_page', compact('page'));
    }

    public function submitContact(Request $request)
    {
        if ($request->filled('company_website')) {
            return back()->with('success', 'Thank you. We have received your message.');
        }

        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'nullable|string|max:255',
            'order_number' => 'nullable|string|max:40',
            'message' => 'required|string|max:2000',
        ]);
        if (! empty($data['order_number'])) {
            $data['message'] = 'Order ID: '.$data['order_number']."\n\n".$data['message'];
        }

        $row = [
            'name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $data['message'],
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('contact_us', 'subject')) {
            $row['subject'] = $data['subject'] ?? null;
        }

        DB::table('contact_us')->insert($row);

        $sent = app(Notifier::class)->contact([
            'name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'subject' => $data['subject'] ?? '',
            'message' => $data['message'],
        ]);

        $notice = 'Thank you. We have received your message.';
        if ($sent['thanks']) {
            $notice .= ' A confirmation has been sent to your email.';
        }

        return back()->with('success', $notice);
    }

    public function products(Request $request)
    {
        $query = DB::table('product')->where('status', 1);

        if ($request->filled('q')) {
            $term = '%'.$request->string('q').'%';
            $query->where(function ($builder) use ($term) {
                $builder->where('product_title', 'like', $term)
                    ->orWhere('sku_id', 'like', $term);
            });
        }

        $category = null;
        $subcategory = null;
        if ($request->filled('category')) {
            $categoryId = $this->catalogueId('category', (string) $request->input('category'));
            $query->where('category_id', $categoryId);
            $category = DB::table('category')->where('id', $categoryId)->where('status', 1)->first();
        }

        if ($request->filled('subcategory')) {
            $subcategoryId = $this->catalogueId('sub_category', (string) $request->input('subcategory'));
            $query->where('sub_category_id', $subcategoryId);
            $subcategory = DB::table('sub_category')->where('id', $subcategoryId)->first();
            if ($subcategory && ! $category) {
                $category = DB::table('category')->where('id', $subcategory->category_id)->where('status', 1)->first();
            }
        }

        if ($request->filled('price_min') && is_numeric($request->input('price_min'))) {
            $query->where('discounted_price', '>=', (float) $request->input('price_min'));
        }
        if ($request->filled('price_max') && is_numeric($request->input('price_max'))) {
            $query->where('discounted_price', '<=', (float) $request->input('price_max'));
        }
        if ($request->input('stock') === '1') {
            $ids = DB::table('product_details')->select('product_id')->groupBy('product_id')->havingRaw('SUM(product_quantity) > 0')->pluck('product_id');
            $query->whereIn('id', $ids->isEmpty() ? [0] : $ids);
        }

        $sort = $request->input('sort', 'name');
        if ($sort === 'price_asc') {
            $query->orderBy('discounted_price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('discounted_price');
        } elseif ($sort === 'newest') {
            $query->orderByDesc('id');
        } else {
            $query->orderBy('product_title');
        }

        $products = $query->paginate(12)->withQueryString();
        $this->attachProductImages(collect($products->items()));

        if ($subcategory) {
            Seo::share([
                'title' => $subcategory->meta_title ?: $subcategory->name.' | Cranzo',
                'description' => $subcategory->meta_description ?: $subcategory->name.' from Cranzo.',
                'keywords' => $subcategory->meta_keywords ?: '',
                'canonical' => CataloguePath::subcategory($subcategory),
            ]);
        } elseif ($request->filled('q')) {
            Seo::share([
                'title' => 'Search: '.$request->input('q').' | Cranzo',
                'robots' => 'noindex,follow',
            ]);
        }

        return view('products', compact('products', 'category', 'subcategory'));
    }

    public function productDetail($slug)
    {
        $product = DB::table('product')
            ->where('status', 1)
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug);
                if (ctype_digit((string) $slug)) {
                    $query->orWhere('id', (int) $slug);
                } else {
                    $query->orWhere('product_title', $slug);
                }
            })
            ->first();

        if (! $product) {
            $redirect = DB::table('product_slug_redirects')->where('slug', $slug)->first();
            $product = $redirect
                ? DB::table('product')->where('id', $redirect->product_id)->where('status', 1)->first()
                : null;
            if (! $product || ! $product->slug) {
                abort(404);
            }

            return redirect(CataloguePath::product($product), 301);
        }

        if (ctype_digit((string) $slug) && $product->slug && $product->slug !== $slug) {
            return redirect(CataloguePath::product($product), 301);
        }

        Seo::forProduct($product);

        $productImages = DB::table('product_images')
            ->where('product_id', $product->id)
            ->get();

        $related = DB::table('product')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->orderByDesc('id')
            ->limit(4)
            ->get();
        $this->attachProductImages($related);

        $category = DB::table('category')->where('id', $product->category_id)->where('status', 1)->first();
        $subcategory = DB::table('sub_category')->where('id', $product->sub_category_id)->where('status', 1)->first();
        $stock = (int) DB::table('product_details')->where('product_id', $product->id)->sum('product_quantity');
        $reviewStats = DB::table('reviews')
            ->where('product_id', $product->id)
            ->where('status', 1)
            ->selectRaw('count(*) as review_count, avg(rating) as review_average')
            ->first();
        $reviewCount = (int) ($reviewStats->review_count ?? 0);
        $reviewAverage = $reviewCount > 0 ? round((float) $reviewStats->review_average, 1) : null;
        $reviews = DB::table('reviews')
            ->leftJoin('users', 'users.id', '=', 'reviews.user_id')
            ->where('reviews.product_id', $product->id)
            ->where('reviews.status', 1)
            ->orderByDesc('reviews.created_date')
            ->limit(20)
            ->get([
                'reviews.review_id',
                'reviews.rating',
                'reviews.review_title',
                'reviews.comments',
                'reviews.image',
                'reviews.created_date',
                'users.first_name',
                'users.last_name',
                'users.username',
            ]);
        $ownReview = auth()->check()
            ? DB::table('reviews')->where('product_id', $product->id)->where('user_id', auth()->id())->first()
            : null;
        $canReview = auth()->check()
            && ! $ownReview
            && ReviewController::purchased((int) $product->id, (int) auth()->id());
        $recentIds = collect(session('shop_recent', []))->prepend($product->id)->unique()->take(8)->values()->all();
        session(['shop_recent' => $recentIds]);
        $recent = DB::table('product')->whereIn('id', $recentIds)->where('id', '!=', $product->id)->where('status', 1)->limit(4)->get();
        $this->attachProductImages($recent);

        return view('product_detail', compact('product', 'productImages', 'related', 'stock', 'reviews', 'reviewCount', 'reviewAverage', 'ownReview', 'canReview', 'recent', 'category', 'subcategory'));
    }

    public function ourSolutionDetail($slug)
    {
        $category = DB::table('category')
            ->where('status', 1)
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug);
                if (ctype_digit((string) $slug)) {
                    $query->orWhere('id', (int) $slug);
                } else {
                    $query->orWhere('name', $slug);
                }
            })
            ->first();

        if (! $category) {
            abort(404);
        }

        if (ctype_digit((string) $slug) && $category->slug && $category->slug !== $slug) {
            return redirect(CataloguePath::category($category), 301);
        }

        Seo::forCategory($category);

        $products = DB::table('product')
            ->where('category_id', $category->id)
            ->where('status', 1)
            ->orderByDesc('id')
            ->get();

        $this->attachProductImages($products);

        $subcategories = DB::table('sub_category')
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        return view('our_solution_detail', compact('category', 'products', 'subcategories'));
    }

    public function blogDetail($slug)
    {
        $blog = DB::table('blogs')
            ->where('slug', $slug)
            ->where('status', 1)
            ->first();

        if (! $blog) {
            abort(404);
        }

        $relatedBlogs = DB::table('blogs')
            ->where('status', 1)
            ->where('id', '!=', $blog->id)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('blog_detail', compact('blog', 'relatedBlogs'));
    }

    public function sitemap()
    {
        $categories = DB::table('category')->where('status', 1)->whereNotNull('slug')->get(['slug', 'updated_at']);
        $subcategories = DB::table('sub_category')->where('status', 1)->whereNotNull('slug')->get(['slug', 'updated_at']);
        $products = DB::table('product')->where('status', 1)->whereNotNull('slug')->get(['slug', 'updated_at']);
        $pages = Schema::hasTable('cms_pages')
            ? DB::table('cms_pages')->where('status', 1)->where('slug', '!=', 'cancellation-policy')->get(['slug', 'updated_at'])
            : collect();

        return response()->view('sitemap', compact('categories', 'subcategories', 'products', 'pages'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /system-auth',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /newsletter',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines), 200)->header('Content-Type', 'text/plain');
    }

    private function catalogueId(string $table, string $value): int
    {
        if (ctype_digit($value)) {
            return (int) $value;
        }

        return (int) DB::table($table)->where('slug', $value)->value('id');
    }
}
