@extends('layout.app')

@section('content')
@php
    $supportEmail = config('mail.from.address');
    $showEmail = is_string($supportEmail) && filter_var($supportEmail, FILTER_VALIDATE_EMAIL) && ! str_contains($supportEmail, 'example.');
    $kickers = [
        'about-us' => 'The shop',
        'privacy-policy' => 'Customer information',
        'returns-exchange' => 'Orders',
        'terms-of-use' => 'Website use',
        'terms-conditions' => 'Ordering',
        'shipping-delivery' => 'Delivery',
        'cancellation-policy' => 'Orders',
        'disclaimer' => 'Product information',
    ];
    $links = [
        'about-us' => ['About Us', 'fa-store'],
        'privacy-policy' => ['Privacy Policy', 'fa-shield-halved'],
        'returns-exchange' => ['Returns & Exchange', 'fa-rotate-left'],
        'shipping-delivery' => ['Shipping & Delivery', 'fa-truck'],
        'cancellation-policy' => ['Cancellation', 'fa-ban'],
        'terms-conditions' => ['Terms & Conditions', 'fa-file-lines'],
        'terms-of-use' => ['Terms of Use', 'fa-scale-balanced'],
        'disclaimer' => ['Disclaimer', 'fa-circle-info'],
        'faq' => ['FAQ', 'fa-circle-question'],
    ];
@endphp
<section class="catalogue-hero">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <nav class="catalogue-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>{{ $page->title }}</span>
        </nav>
        <p class="catalogue-kicker">{{ $kickers[$page->slug] ?? 'Cranzo' }}</p>
        <h1>{{ $page->title }}</h1>
        @if($page->excerpt)
            <p class="catalogue-lead">{{ $page->excerpt }}</p>
        @endif
    </div>
</section>
<section class="info-page">
    <div class="max-w-6xl mx-auto px-4 py-8 grid lg:grid-cols-[minmax(0,1fr)_280px] gap-6 items-start">
        <article class="info-prose">
            {!! \App\Support\HtmlCleaner::clean($page->content) !!}
            @if($page->slug === 'about-us')
                <div class="info-cta">
                    <div>
                        <h2>Browse the catalogue</h2>
                        <p>See the car and bike accessories currently listed by Cranzo.</p>
                    </div>
                    <div class="info-cta-actions">
                        <a class="info-btn" href="{{ url('/products') }}">Shop products</a>
                        <a class="info-btn is-light" href="{{ url('/contact-us') }}">Contact the shop</a>
                    </div>
                </div>
            @endif
        </article>
        <aside class="grid gap-4">
            @foreach($links as $slug => [$label, $icon])
                @if($slug !== $page->slug)
                    <a class="contact-aside" href="{{ \App\Support\CmsPages::url($slug) }}">
                        <span class="contact-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                        <span><strong>{{ $label }}</strong></span>
                    </a>
                @endif
            @endforeach
            @if($showEmail)
                <a class="contact-aside" href="mailto:{{ $supportEmail }}">
                    <span class="contact-icon"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
                    <span>
                        <strong>Email</strong>
                        <span>{{ $supportEmail }}</span>
                    </span>
                </a>
            @endif
        </aside>
    </div>
</section>
@endsection