@extends('layout.app')

@section('content')
@php
    $groups = [
        'General' => [1, 3],
        'Products and compatibility' => [4, 6],
        'Orders and payments' => [7, 10],
        'Shipping and delivery' => [11, 13],
        'Returns and refunds' => [14, 16],
        'Account and support' => [17, 18],
    ];
@endphp
<section class="catalogue-hero">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <nav class="catalogue-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>{{ $page->title }}</span>
        </nav>
        <p class="catalogue-kicker">Help</p>
        <h1>{{ $page->title }}</h1>
        @if($page->excerpt)
            <p class="catalogue-lead">{{ $page->excerpt }}</p>
        @endif
    </div>
</section>
<section class="info-page">
    <div class="max-w-3xl mx-auto px-4 py-8 grid gap-6">
        @php $shown = []; @endphp
        @foreach($groups as $label => [$from, $to])
            @php $items = $faqs->filter(fn ($faq) => (int) $faq->sort_order >= $from && (int) $faq->sort_order <= $to); @endphp
            @if($items->isNotEmpty())
                <section>
                    <h2 class="text-lg font-semibold mb-3">{{ $label }}</h2>
                    <div class="grid gap-3">
                        @foreach($items as $faq)
                            @php $shown[] = $faq->id; @endphp
                            <details class="info-prose" style="padding:0">
                                <summary class="px-4 py-3 font-medium cursor-pointer">{{ $faq->question }}</summary>
                                <div class="px-4 pb-4">
                                    {!! \App\Support\HtmlCleaner::clean($faq->answer) !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
        @foreach($faqs->reject(fn ($faq) => in_array($faq->id, $shown, true)) as $faq)
            <details class="info-prose" style="padding:0">
                <summary class="px-4 py-3 font-medium cursor-pointer">{{ $faq->question }}</summary>
                <div class="px-4 pb-4">{!! \App\Support\HtmlCleaner::clean($faq->answer) !!}</div>
            </details>
        @endforeach
        @if($faqs->isEmpty())
            <p class="info-prose">No questions are published yet.</p>
        @endif
    </div>
</section>
@endsection