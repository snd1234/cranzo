@extends('layout.app')

@section('content')
<section class="about-hero">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <nav class="about-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>Contact Us</span>
        </nav>
        <p class="about-kicker">Cranzo customer care</p>
        <h1>Contact us</h1>
        <p>Ask about a product’s features, specifications, availability, or suitability before you order. If you already have an order, include the order number so we can find it.</p>
    </div>
</section>
<section class="contact-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="contact-details">
            <a class="contact-detail" href="tel:+918800923571">
                <span class="contact-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                <span>
                    <strong>Contact number</strong>
                    <span>+91 88009 23571</span>
                </span>
            </a>
            <a class="contact-detail" href="mailto:support@cranzo.co.in">
                <span class="contact-icon"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
                <span>
                    <strong>Email</strong>
                    <span>support@cranzo.co.in</span>
                </span>
            </a>
            <div class="contact-detail">
                <span class="contact-icon"><i class="fa-solid fa-file-invoice" aria-hidden="true"></i></span>
                <span>
                    <strong>GST number</strong>
                    <span>07AAYFM4676L1Z9</span>
                </span>
            </div>
        </div>

        <div class="contact-layout">
            <div>
                @if(session('success'))
                    <p class="contact-success" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ session('success') }}</p>
                @endif
                <form action="{{ route('contact.submit') }}" method="post" class="contact-card" id="contact-form">
                    @csrf
                    <h2><i class="fa-regular fa-paper-plane" aria-hidden="true"></i> Write to us</h2>
                    <p class="contact-form-note">A sales executive may also call after checkout to confirm the product and your requirement.</p>
                    <label class="hidden" aria-hidden="true">Company website
                        <input name="company_website" tabindex="-1" autocomplete="off">
                    </label>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <label class="checkout-field">Name
                            <span class="checkout-input"><i class="fa-regular fa-user" aria-hidden="true"></i><input name="full_name" value="{{ old('full_name') }}" required maxlength="255" autocomplete="name" placeholder="Your name"></span>
                        </label>
                        <label class="checkout-field">Email
                            <span class="checkout-input"><i class="fa-regular fa-envelope" aria-hidden="true"></i><input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" placeholder="Email address"></span>
                        </label>
                        <label class="checkout-field">Phone
                            <span class="checkout-input"><i class="fa-solid fa-phone" aria-hidden="true"></i><input name="phone" value="{{ old('phone') }}" required maxlength="20" autocomplete="tel" placeholder="Phone number"></span>
                        </label>
                        <label class="checkout-field">Subject
                            <span class="checkout-input"><i class="fa-regular fa-comment" aria-hidden="true"></i><input name="subject" value="{{ old('subject') }}" maxlength="255" placeholder="What is this about?"></span>
                        </label>
                        <label class="checkout-field sm:col-span-2">Order ID <span class="text-stone-500 font-normal">(optional)</span>
                            <span class="checkout-input"><i class="fa-solid fa-receipt" aria-hidden="true"></i><input name="order_number" value="{{ old('order_number') }}" maxlength="40" placeholder="If this is about an existing order"></span>
                        </label>
                        <label class="checkout-field sm:col-span-2">Message
                            <span class="checkout-input checkout-input-area"><i class="fa-regular fa-message" aria-hidden="true"></i><textarea name="message" required maxlength="2000" placeholder="Tell us about the product or your order">{{ old('message') }}</textarea></span>
                        </label>
                    </div>
                    @if($errors->any())
                        <div class="contact-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                    @endif
                    <button class="checkout-place" type="submit">Send message</button>
                </form>
            </div>
            <aside class="contact-side">
                <div class="contact-aside">
                    <span class="contact-icon"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
                    <span>
                        <strong>Before you order</strong>
                        <span>Ask about features, specifications, availability, and whether the product suits your vehicle.</span>
                    </span>
                </div>
                <div class="contact-aside">
                    <span class="contact-icon"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
                    <span>
                        <strong>Existing orders</strong>
                        <span>Share your order number if the message is about an order you have already placed.</span>
                    </span>
                </div>
                <div class="contact-aside">
                    <span class="contact-icon"><i class="fa-solid fa-store" aria-hidden="true"></i></span>
                    <span>
                        <strong>Cranzo</strong>
                        <span>A brand of Monit Enterprises. GSTIN 07AAYFM4676L1Z9.</span>
                    </span>
                </div>
            </aside>
        </div>
        <div class="contact-map">
            <div class="contact-map-head">
                <h2>Find us</h2>
                <a href="https://maps.app.goo.gl/e4AJrpCphkhFpKNp7?g_st=aw" target="_blank" rel="noopener noreferrer">Open in Google Maps</a>
            </div>
            <iframe
                title="Monit Enterprises on Google Maps"
                src="https://maps.google.com/maps?q=Monit%20Enterprises%2C%20D%201089%20J%20J%20colony%20Shiv%20Vihar%2C%20Hastsal%2C%20Uttam%20Nagar%2C%20New%20Delhi%2C%20Delhi%20110059&amp;z=16&amp;output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>
@endsection
