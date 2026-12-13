@extends('layout.app')

@section('content')
<section class="about-hero">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <nav class="about-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>Returns &amp; Exchange</span>
        </nav>
        <p class="about-kicker">Cranzo by Monit Enterprises</p>
        <h1>Returns &amp; exchange</h1>
        <p>Cranzo offers a 7-day return and exchange policy. Ask within 7 days of receiving the product, and include your order number so we can find it.</p>
    </div>
</section>
<section class="about-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="about-stats">
            <article>
                <strong>7 days</strong>
                <span>Return window from the day you receive the product</span>
            </article>
            <article>
                <strong>7 days</strong>
                <span>Exchange window from the day you receive the product</span>
            </article>
            <article>
                <strong>Order number</strong>
                <span>Share it with every return or exchange request</span>
            </article>
            <article>
                <strong>Support</strong>
                <span>support@cranzo.co.in · +91 88009 23571</span>
            </article>
        </div>
        <div class="policy-board">
            <article class="about-card">
                <p class="about-kicker"><i class="fa-regular fa-calendar" aria-hidden="true"></i> The window</p>
                <h2>7-day return and exchange</h2>
                <p>You can request a return or an exchange within 7 days of receiving the product.</p>
                <p>Contact Cranzo inside that window with your order number. A request made after 7 days is outside this policy.</p>
                <p>Nothing on this page limits rights available to customers under applicable consumer protection laws.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-box-open" aria-hidden="true"></i> When to ask</p>
                <h2>Reasons we look at</h2>
                <p>A return or exchange request may be considered when:</p>
                <ul>
                    <li>The product arrived damaged.</li>
                    <li>The product is not the one you ordered.</li>
                    <li>Components or accessories that should have been included are missing.</li>
                    <li>There is a manufacturing defect.</li>
                </ul>
                <p>If a product page says that item cannot be returned, that note applies to the product.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i> What we need</p>
                <h2>Conditions</h2>
                <ul>
                    <li>The request is made within 7 days of delivery.</li>
                    <li>You share the order number.</li>
                    <li>You keep the original packaging and included accessories wherever possible.</li>
                    <li>You share photographs when the product is damaged, incorrect, or incomplete.</li>
                </ul>
                <p>Cranzo confirms the request before a return or exchange goes ahead. Sending the item back before that confirmation is not the request.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-rotate" aria-hidden="true"></i> Exchange</p>
                <h2>Asking for a different item</h2>
                <p>An exchange is available within the same 7 days, when the replacement is in stock and the request meets the conditions above.</p>
                <p>If the exchange is not possible, an eligible refund may be considered instead.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i> Refund</p>
                <h2>After a return is accepted</h2>
                <p>An approved refund follows the payment method used for the order, after the returned product has been received and checked.</p>
                <p>How long the amount takes to appear depends on the bank or payment provider.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-camera" aria-hidden="true"></i> Damaged or wrong item</p>
                <h2>Tell us promptly</h2>
                <p>If the item is damaged or not what you ordered, contact Cranzo within 7 days. Send the order number, a short description, and photographs of the item and the packing.</p>
            </article>
        </div>
        <div class="policy-contact-block">
            <div>
                <p class="about-kicker"><i class="fa-solid fa-headset" aria-hidden="true"></i> How to request</p>
                <h2>Contact the shop</h2>
                <p>Email or call with your order number, the reason for the return or exchange, and photographs where they help. Wait for confirmation and the next instructions. A sales executive may also have spoken with you after the order to confirm the product before it was processed.</p>
            </div>
            <div class="contact-details">
                <a class="contact-detail" href="mailto:support@cranzo.co.in">
                    <span class="contact-icon"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
                    <span><strong>Email</strong><span>support@cranzo.co.in</span></span>
                </a>
                <a class="contact-detail" href="tel:+918800923571">
                    <span class="contact-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                    <span><strong>Contact number</strong><span>+91 88009 23571</span></span>
                </a>
                <a class="contact-detail" href="{{ url('/contact-us') }}">
                    <span class="contact-icon"><i class="fa-regular fa-message" aria-hidden="true"></i></span>
                    <span><strong>Message</strong><span>Use the contact form</span></span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
