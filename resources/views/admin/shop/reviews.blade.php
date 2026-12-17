@extends('layout.admin')

@section('content')
@php
    $statusLabel = function ($status) {
        return match ((int) $status) {
            1 => 'Published',
            2 => 'Rejected',
            default => 'Pending',
        };
    };
    $statusBadge = function ($status) {
        return match ((int) $status) {
            1 => 'bg-success',
            2 => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    };
    $customerName = function ($review) {
        $name = trim(($review->first_name ?? '').' '.($review->last_name ?? ''));

        return $name !== '' ? $name : ($review->username ?: 'Customer');
    };
@endphp
<main>
    <div class="container-fluid px-4">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mt-4 mb-3">
            <div>
                <h1 class="mb-1">Reviews</h1>
                <p class="text-muted mb-0">Customer reviews stay hidden until they are approved.</p>
            </div>
            <span class="badge rounded-pill text-bg-secondary fs-6">{{ number_format($reviews->total()) }} shown</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <form class="row g-2 align-items-end" method="get" action="{{ route('reviews.index') }}">
                    <div class="col-lg-5">
                        <label class="form-label small text-muted mb-1" for="review-product">Product</label>
                        <select id="review-product" name="product_id" class="form-select">
                            <option value="">All products</option>
                            @foreach($products as $product)
                                <option value="{{ $product->product_id }}" @selected($productId === (int) $product->product_id)>{{ $product->product_title ?: 'Product #'.$product->product_id }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-lg-2">
                        <label class="form-label small text-muted mb-1" for="review-rating">Rating</label>
                        <select id="review-rating" name="rating" class="form-select">
                            <option value="">All ratings</option>
                            @for($star = 5; $star >= 1; $star--)
                                <option value="{{ $star }}" @selected($rating === $star)>{{ $star }} star{{ $star === 1 ? '' : 's' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-6 col-lg-2">
                        <label class="form-label small text-muted mb-1" for="review-status">Status</label>
                        <select id="review-status" name="status" class="form-select">
                            <option value="">All statuses</option>
                            <option value="0" @selected($status === '0')>Pending</option>
                            <option value="1" @selected($status === '1')>Published</option>
                            <option value="2" @selected($status === '2')>Rejected</option>
                        </select>
                    </div>
                    <div class="col-lg-3 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Filter</button>
                        @if($productId || $rating || $status !== '')
                            <a class="btn btn-outline-secondary" href="{{ route('reviews.index') }}">Clear</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                            <tr>
                                <td class="fw-semibold">{{ $customerName($review) }}</td>
                                <td>{{ $review->product_title ?: 'Product removed' }}</td>
                                <td>{{ (int) $review->rating }}/5</td>
                                <td style="min-width: 16rem;">
                                    <div class="fw-semibold">{{ $review->review_title }}</div>
                                    <div class="small text-muted mt-1" style="white-space: pre-wrap;">{{ $review->comments }}</div>
                                    @if(! empty($review->image) && is_file(public_path('uploads/reviews/'.basename($review->image))))
                                        <a href="{{ asset('uploads/reviews/'.basename($review->image)) }}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{ asset('uploads/reviews/'.basename($review->image)) }}" alt="Review photo" class="mt-2 border rounded" style="width:64px;height:64px;object-fit:cover;">
                                        </a>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $review->created_date ? \Illuminate\Support\Carbon::parse($review->created_date)->format('d M Y') : '—' }}</td>
                                <td><span class="badge {{ $statusBadge($review->status) }}">{{ $statusLabel($review->status) }}</span></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @if((int) $review->status !== 1)
                                            <form method="post" action="{{ route('reviews.update', $review->review_id) }}">
                                                @csrf
                                                <input type="hidden" name="action" value="{{ (int) $review->status === 2 ? 'publish' : 'approve' }}">
                                                <button class="btn btn-sm btn-success" type="submit">{{ (int) $review->status === 2 ? 'Publish' : 'Approve' }}</button>
                                            </form>
                                        @else
                                            <form method="post" action="{{ route('reviews.update', $review->review_id) }}">
                                                @csrf
                                                <input type="hidden" name="action" value="unpublish">
                                                <button class="btn btn-sm btn-outline-dark" type="submit">Unpublish</button>
                                            </form>
                                        @endif
                                        @if((int) $review->status !== 2)
                                            <form method="post" action="{{ route('reviews.update', $review->review_id) }}">
                                                @csrf
                                                <input type="hidden" name="action" value="reject">
                                                <button class="btn btn-sm btn-outline-warning" type="submit">Reject</button>
                                            </form>
                                        @endif
                                        <form method="post" action="{{ route('reviews.update', $review->review_id) }}" onsubmit="return confirm('Delete this review?');">
                                            @csrf
                                            <input type="hidden" name="action" value="delete">
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">No reviews match this filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $reviews->links('pagination::bootstrap-5') }}</div>
    </div>
</main>
@endsection
