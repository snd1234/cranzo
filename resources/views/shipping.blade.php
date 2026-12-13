@extends('layout.app')

@section('content')
<section class="about-hero">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <nav class="about-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>Shipping &amp; Delivery</span>
        </nav>
        <p class="about-kicker">Delivery</p>
        <h1>Shipping &amp; delivery</h1>
        <p>Cranzo delivers car and bike accessories across India. Delivery time depends on your address and the courier. Cranzo does not promise one delivery time for every location.</p>
    </div>
</section>
<section class="about-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="about-grid">
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-box" aria-hidden="true"></i> Processing</p>
                <h2>After you place an order</h2>
                <p>Orders are processed after the order is placed. Where you pay online, processing follows payment verification. The time this takes can vary with product availability and the number of orders.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i> Locations</p>
                <h2>Where we deliver</h2>
                <p>Cranzo serves addresses across India that our shipping partners can reach. Enter your delivery address at checkout. Whether that address can be delivered is confirmed with the order.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-regular fa-clock" aria-hidden="true"></i> Timing</p>
                <h2>How long it takes</h2>
                <p>Any date shared with your order is an estimate for that shipment. It can change because of:</p>
                <ul>
                    <li>Your location</li>
                    <li>Courier availability</li>
                    <li>Weather</li>
                    <li>Public holidays</li>
                    <li>Other delays in transit</li>
                </ul>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i> Charges</p>
                <h2>Shipping charges</h2>
                <p>Any shipping charge is shown at checkout before you place the order.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Tracking</p>
                <h2>After dispatch</h2>
                <p>When a tracking update is available, it is sent to the contact details on the order. If you are signed in, you can also open the order from your account.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Delivery issues</p>
                <h2>If something is wrong</h2>
                <p>Contact Cranzo with your order number if an order is delayed, marked delivered but not received, or arrives damaged.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-house" aria-hidden="true"></i> Your address</p>
                <h2>Check the address</h2>
                <p>You are responsible for the address entered at checkout. An incorrect address can delay delivery or add a further charge.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-regular fa-envelope" aria-hidden="true"></i> Help</p>
                <h2>Shipping questions</h2>
                <p>Email <a href="mailto:support@cranzo.co.in">support@cranzo.co.in</a> or call <a href="tel:+918800923571">+91 88009 23571</a>. Include your order number if the question is about an order you have already placed.</p>
            </article>
        </div>
        <div class="info-cta">
            <div>
                <h2>Need help with a shipment?</h2>
                <p>Send the order number and we can look it up.</p>
            </div>
            <div class="info-cta-actions">
                <a class="info-btn" href="{{ url('/contact-us') }}">Contact the shop</a>
                <a class="info-btn is-light" href="{{ url('/faq') }}">Read the FAQ</a>
            </div>
        </div>
    </div>
</section>
@endsection
