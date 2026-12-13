@extends('layout.app')

@section('content')
<section class="about-hero">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <nav class="about-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>FAQ</span>
        </nav>
        <p class="about-kicker">Help</p>
        <h1>Questions about shopping at Cranzo</h1>
        <p>Answers about the brand, choosing a product, placing an order, and contacting the shop.</p>
    </div>
</section>
<section class="faq-page">
    <div class="faq-board max-w-7xl mx-auto px-4 sm:px-6 py-8">
        @foreach($faqs as $faq)
            <details class="faq-item">
                <summary>
                    <span>{{ $faq->question }}</span>
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </summary>
                <div class="faq-answer">{!! \App\Support\HtmlCleaner::clean($faq->answer) !!}</div>
            </details>
        @endforeach
        @if($faqs->isEmpty())
            <p class="faq-empty">No questions are published yet.</p>
        @endif
        <div class="info-cta">
            <div>
                <h2>Still need a product answer?</h2>
                <p>Customer care can explain features, specifications, availability, and suitability before you order.</p>
            </div>
            <div class="info-cta-actions">
                <a class="info-btn" href="{{ url('/contact-us') }}">Contact the shop</a>
                <a class="info-btn is-light" href="{{ url('/products') }}">Shop products</a>
            </div>
        </div>
    </div>
</section>
@endsection
