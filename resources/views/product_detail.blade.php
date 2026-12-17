@extends('layout.app')

@section('content')
@php
    $gallery = $productImages->map(function ($image) {
        $image->file = $image->image ?: $image->thumbnail;
        $image->ready = $image->file && is_file(public_path('uploads/products/'.$image->file));
        return $image;
    })->filter(fn ($image) => $image->ready)->values();
    $hero = $gallery->first();
    $selling = (float) $product->discounted_price;
    $regular = (float) $product->actual_price;
    $off = $regular > $selling && $regular > 0 ? (int) round((($regular - $selling) / $regular) * 100) : null;
    $shownStock = $stock;
@endphp
<section class="bg-stone-50">
    <div class="max-w-7xl mx-auto px-4 py-6 md:py-10">
        <nav class="text-sm text-stone-500 mb-5 flex flex-wrap gap-2" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-slate-900">Home</a>
            <span aria-hidden="true">/</span>
            @if($category)
                <a href="{{ \App\Support\CataloguePath::category($category) }}" class="hover:text-slate-900">{{ $category->name }}</a>
                <span aria-hidden="true">/</span>
            @endif
            @if($subcategory)
                <a href="{{ \App\Support\CataloguePath::subcategory($subcategory) }}" class="hover:text-slate-900">{{ $subcategory->name }}</a>
                <span aria-hidden="true">/</span>
            @endif
            <span class="text-slate-800">{{ $product->product_title }}</span>
        </nav>
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-start">
            <div>
                <div class="shop-card overflow-hidden bg-white aspect-square flex items-center justify-center">
                    @if($hero)
                        <img id="product-photo" src="{{ asset('uploads/products/'.$hero->file) }}" alt="{{ $product->product_title }}" class="h-full w-full object-contain p-4">
                    @else
                        <p class="text-stone-400 p-10">Image coming soon</p>
                    @endif
                </div>
                @if($gallery->count() > 1)
                    <div class="mt-3 flex gap-2">
                        @foreach($gallery as $thumb)
                            <button type="button" data-gallery data-src="{{ asset('uploads/products/'.$thumb->file) }}" class="gallery-thumb shop-card overflow-hidden w-20 h-20 bg-white {{ $loop->first ? 'is-selected' : '' }}" aria-label="Show photo {{ $loop->iteration }}">
                                <img src="{{ asset('uploads/products/'.$thumb->file) }}" alt="" class="h-full w-full object-contain p-1">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="lg:pt-2">
                <p class="text-xs font-medium tracking-wide uppercase text-stone-500">SKU {{ $product->sku_id }}</p>
                <h1 class="text-2xl md:text-4xl font-semibold text-slate-950 mt-2 leading-tight">{{ $product->product_title }}</h1>
                <p class="mt-3 flex flex-wrap items-center gap-2 text-sm text-stone-600">
                    <span class="inline-flex items-center gap-0.5 text-amber-500" aria-hidden="true">
                        @for($star = 1; $star <= 5; $star++)
                            <i class="fa-{{ $reviewAverage !== null && $star <= round($reviewAverage) ? 'solid' : 'regular' }} fa-star"></i>
                        @endfor
                    </span>
                    @if($reviewCount > 0)
                        <a href="#reviews" class="hover:text-slate-900">{{ number_format($reviewAverage, 1) }} · {{ $reviewCount }} {{ $reviewCount === 1 ? 'review' : 'reviews' }}</a>
                    @else
                        <span>No reviews yet</span>
                    @endif
                </p>
                <div class="mt-5 flex flex-wrap items-end gap-3">
                    <span class="text-4xl font-semibold text-slate-950">₹{{ number_format($selling, 0) }}</span>
                    @if($regular > $selling)
                        <span class="text-lg text-stone-400 line-through mb-1">₹{{ number_format($regular, 0) }}</span>
                        @if($off)<span class="mb-1 rounded-full bg-amber-100 text-amber-800 px-2.5 py-1 text-sm font-semibold">{{ $off }}% off</span>@endif
                    @endif
                    <span class="mb-1 inline-flex items-center rounded-full px-3 py-1 text-sm font-medium {{ $shownStock > 0 ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-700' }}" id="stock-label">{{ $shownStock > 0 ? 'In stock' : 'Out of stock' }}</span>
                </div>
                <p class="mt-3 text-sm text-stone-600"><i class="fa-solid fa-truck text-stone-400 mr-2"></i>{{ $product->cod_available ? 'Cash on delivery is available.' : 'Cash on delivery can still be selected at checkout.' }}</p>

                <form action="{{ route('cart.add') }}" method="post" class="shop-card mt-6 p-4 grid gap-3" @if($stock < 1) onsubmit="return false" @endif>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <label class="text-sm font-medium text-slate-800" for="quantity">Quantity
                        <input id="quantity" name="quantity" type="number" min="1" max="{{ min(10, max(1, $shownStock)) }}" value="1" class="shop-field sm:max-w-28" @disabled($stock < 1)>
                    </label>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <button class="bg-slate-950 text-white rounded-full px-6 py-3 font-medium disabled:opacity-40 disabled:cursor-not-allowed" type="{{ $stock > 0 ? 'submit' : 'button' }}" @disabled($stock < 1)>Add to cart</button>
                        <button class="bg-amber-500 text-slate-950 rounded-full px-6 py-3 font-medium disabled:opacity-40 disabled:cursor-not-allowed" type="{{ $stock > 0 ? 'submit' : 'button' }}" name="buy_now" value="1" @disabled($stock < 1)>Buy now</button>
                    </div>
                </form>
                <form action="{{ route('wishlist.store') }}" method="post" class="mt-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button class="inline-flex items-center gap-2 rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-medium" type="submit"><i class="fa-regular fa-heart"></i> Save to wishlist</button>
                </form>
                <ul class="product-assurances">
                    <li><i class="fa-solid fa-truck-fast" aria-hidden="true"></i><span>Free Delivery</span></li>
                    <li><i class="fa-solid fa-rotate" aria-hidden="true"></i><span>7 days Replacement</span></li>
                    <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>Secure transaction</span></li>
                </ul>
                @php
                    $highlights = \App\Support\HtmlCleaner::clean($product->product_highlights ?? '');
                    $highlightText = trim(str_replace("\u{00A0}", '', html_entity_decode(strip_tags($highlights))));
                @endphp
                @if($highlightText !== '')
                    <div class="mt-4">
                        <h2 class="text-lg font-semibold text-slate-950">Highlights</h2>
                        <div class="cms-prose text-stone-700">{!! $highlights !!}</div>
                    </div>
                @endif
                @if($errors->any())
                    <p class="text-red-700 text-sm mt-3">{{ $errors->first() }}</p>
                @endif
            </div>
        </div>
    </div>
</section>

@php
    $information = \App\Support\HtmlCleaner::clean($product->product_information ?? '');
    $informationText = trim(str_replace("\u{00A0}", '', html_entity_decode(strip_tags($information))));
@endphp
@if($informationText !== '')
<section class="max-w-7xl mx-auto px-4 pt-4">
    <div class="shop-card p-5 md:p-8">
        <h2 class="text-xl font-semibold text-slate-950">Product information</h2>
        <div class="cms-prose mt-2 text-stone-700">{!! $information !!}</div>
    </div>
</section>
@endif

<section class="max-w-7xl mx-auto px-4 pt-4 pb-6">
    <div class="shop-card p-5 md:p-8">
        <h2 class="text-xl font-semibold text-slate-950">Description</h2>
        <div class="cms-prose mt-2 text-stone-700">
            {!! \App\Support\HtmlCleaner::clean($product->description) !!}
        </div>
    </div>
</section>

<section id="reviews" class="max-w-7xl mx-auto px-4 pb-8">
    <div class="shop-card p-5 md:p-8">
        @php
            $reviewerName = function ($review) {
                $name = trim(($review->first_name ?? '').' '.($review->last_name ?? ''));

                return $name !== '' ? $name : ($review->username ?: 'Customer');
            };
        @endphp
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-slate-950">Customer reviews</h2>
                <p class="mt-2 flex flex-wrap items-center gap-2 text-sm text-stone-600">
                    <span class="inline-flex items-center gap-0.5 text-amber-500" aria-hidden="true">
                        @for($star = 1; $star <= 5; $star++)
                            <i class="fa-{{ $reviewAverage !== null && $star <= round($reviewAverage) ? 'solid' : 'regular' }} fa-star"></i>
                        @endfor
                    </span>
                    @if($reviewCount > 0)
                        <span>{{ number_format($reviewAverage, 1) }} out of 5 · {{ $reviewCount }} {{ $reviewCount === 1 ? 'review' : 'reviews' }}</span>
                    @else
                        <span>No reviews yet</span>
                    @endif
                </p>
            </div>
        </div>

        @if(session('success'))
            <p class="mt-4 rounded-xl bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</p>
        @endif

        <div class="mt-6 border-t border-stone-200 pt-6">
            <h3 class="text-lg font-semibold text-slate-950">How was the item?</h3>
            <div class="mt-3 flex items-center gap-3">
                @if($hero)
                    <img src="{{ asset('uploads/products/'.$hero->file) }}" alt="" class="h-14 w-14 rounded-lg border border-stone-200 object-contain bg-white p-1">
                @endif
                <p class="text-sm font-medium text-slate-800">{{ $product->product_title }}</p>
            </div>

            @if($canReview)
                <form action="{{ route('reviews.store') }}" method="post" enctype="multipart/form-data" class="review-form mt-5 grid gap-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    @if(auth()->check())
                        <p class="text-sm text-stone-600">Reviewing as {{ trim(auth()->user()->first_name.' '.(auth()->user()->last_name ?? '')) ?: auth()->user()->username }}</p>
                    @endif
                    <fieldset>
                        <legend class="text-sm font-semibold text-slate-900">Your rating</legend>
                        <div class="review-stars mt-2">
                            @for($star = 5; $star >= 1; $star--)
                                <input id="rating-{{ $star }}" type="radio" name="rating" value="{{ $star }}" @checked((int) old('rating') === $star) @required($star === 5)>
                                <label for="rating-{{ $star }}"><i class="fa-solid fa-star" aria-hidden="true"></i><span class="sr-only">{{ $star }} {{ $star === 1 ? 'star' : 'stars' }}</span></label>
                            @endfor
                        </div>
                        @error('rating')<p class="text-red-700 text-sm mt-2">{{ $message }}</p>@enderror
                    </fieldset>
                    <label class="grid gap-2 text-sm font-semibold text-slate-900" for="review-comments">
                        Write a review
                        <textarea id="review-comments" name="comments" required minlength="2" maxlength="2000" rows="5" class="shop-field font-normal" placeholder="What should other customers know?">{{ old('comments') }}</textarea>
                    </label>
                    @error('comments')<p class="text-red-700 text-sm">{{ $message }}</p>@enderror
                    <label class="grid gap-2 text-sm font-semibold text-slate-900" for="review-image">
                        Share a photo
                        <input id="review-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="shop-field font-normal">
                        <span class="font-normal text-stone-500">Optional. JPG, PNG, or WEBP up to 2 MB.</span>
                    </label>
                    @error('image')<p class="text-red-700 text-sm">{{ $message }}</p>@enderror
                    <label class="grid gap-2 text-sm font-semibold text-slate-900" for="review-title">
                        Title your review
                        <input id="review-title" name="review_title" required maxlength="120" value="{{ old('review_title') }}" class="shop-field font-normal" placeholder="What's most important to know?">
                    </label>
                    @error('review_title')<p class="text-red-700 text-sm">{{ $message }}</p>@enderror
                    @error('review')<p class="text-red-700 text-sm">{{ $message }}</p>@enderror
                    <button class="site-gold-btn border-0 cursor-pointer justify-self-start" type="submit">Submit</button>
                </form>
            @elseif($ownReview)
                <p class="mt-4 text-sm text-stone-600">
                    @if((int) $ownReview->status === 1)
                        Your review is published above.
                    @elseif((int) $ownReview->status === 2)
                        Your review was not published.
                    @else
                        Your review has been submitted and is waiting for approval.
                    @endif
                </p>
            @elseif(auth()->check())
                <p class="mt-4 text-sm text-stone-600">You can review this product after you buy it.</p>
            @else
                <p class="mt-4 text-sm text-stone-600"><a class="font-semibold text-slate-950 underline" href="{{ route('customer.login') }}">Sign in</a> to review this product after you buy it.</p>
            @endif
        </div>

        <div class="mt-8 grid gap-5">
            @forelse($reviews as $review)
                <article class="border-t border-stone-200 pt-5">
                    <p class="text-sm font-semibold text-slate-900">{{ $reviewerName($review) }}</p>
                    <p class="mt-1 inline-flex items-center gap-0.5 text-amber-500 text-sm" aria-label="{{ (int) $review->rating }} out of 5 stars">
                        @for($star = 1; $star <= 5; $star++)
                            <i class="fa-{{ $star <= (int) $review->rating ? 'solid' : 'regular' }} fa-star" aria-hidden="true"></i>
                        @endfor
                    </p>
                    <h3 class="mt-2 font-semibold text-slate-950">{{ $review->review_title }}</h3>
                    <p class="mt-1 text-sm text-stone-500">{{ $review->created_date ? \Illuminate\Support\Carbon::parse($review->created_date)->format('d M Y') : '' }}</p>
                    <p class="mt-2 text-stone-700 whitespace-pre-wrap">{{ $review->comments }}</p>
                    @if(! empty($review->image) && is_file(public_path('uploads/reviews/'.basename($review->image))))
                        <img src="{{ asset('uploads/reviews/'.basename($review->image)) }}" alt="Photo from {{ $reviewerName($review) }}" class="mt-3 h-28 w-28 rounded-lg border border-stone-200 object-cover bg-white">
                    @endif
                </article>
            @empty
                <p class="text-sm text-stone-500">Reviews will appear here.</p>
            @endforelse
        </div>
    </div>
</section>

@if($recent->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 pb-8">
    <h2 class="text-xl font-semibold text-slate-950 mb-4">Recently viewed</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($recent as $item)
            @include('partials.product_card', ['product' => $item])
        @endforeach
    </div>
</section>
@endif
@if($related->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 pb-12">
    <h2 class="text-xl font-semibold text-slate-950 mb-4">More in this category</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($related as $item)
            @include('partials.product_card', ['product' => $item])
        @endforeach
    </div>
</section>
@endif
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->product_title,
    'sku' => $product->sku_id,
    'description' => \Illuminate\Support\Str::limit(trim(strip_tags($product->description)), 300, ''),
    'offers' => [
        '@type' => 'Offer',
        'priceCurrency' => 'INR',
        'price' => number_format((float) $product->discounted_price, 2, '.', ''),
        'availability' => $stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'url' => \App\Support\CataloguePath::product($product),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection
