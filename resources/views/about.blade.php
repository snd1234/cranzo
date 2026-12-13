@extends('layout.app')

@section('content')
<section class="about-hero">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <nav class="about-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>About Us</span>
        </nav>
        <p class="about-kicker">A brand by Monit Enterprises</p>
        <h1>Your vehicle, our priority.</h1>
        <p>Cranzo is your destination for quality car and bike accessories. The right accessories improve appearance, comfort, convenience, and everyday use.</p>
    </div>
</section>

<section class="about-page">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="about-stats">
            <article>
                <strong>2016</strong>
                <span>Monit Enterprises established</span>
            </article>
            <article>
                <strong>2021</strong>
                <span>Cranzo brand launched</span>
            </article>
            <article>
                <strong>10,000+</strong>
                <span>Products sold</span>
            </article>
            <article>
                <strong>6,000+</strong>
                <span>Unique customers served</span>
            </article>
        </div>

        <div class="about-grid">
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-flag" aria-hidden="true"></i> Welcome</p>
                <h2>Welcome to Cranzo</h2>
                <p>Cranzo, a brand of Monit Enterprises, is your destination for quality car and bike accessories. We believe that your vehicle deserves the right accessories to enhance its appearance, comfort, convenience, and functionality.</p>
                <p>Our journey began in 2016 with the establishment of Monit Enterprises, followed by the launch of our dedicated automotive accessories brand, Cranzo, in 2021.</p>
                <p>With a passion for automobiles and a commitment to customer satisfaction, we aim to make quality automotive accessories easily accessible to car and bike enthusiasts across India.</p>
                <p>From car covers, wheel accessories, wiper blades, and floor mats to bike covers, horns, and other automotive essentials, we offer a growing range of products to meet your vehicle's needs.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-road" aria-hidden="true"></i> Our story</p>
                <h2>A journey of trust and growth</h2>
                <p>The journey of Monit Enterprises started in 2016, with a vision to establish a strong presence in the automotive accessories industry.</p>
                <p>In 2021, we launched Cranzo, our dedicated brand focused on providing a wide range of car and bike accessories to customers across India.</p>
                <p>Over the years, we have established our presence on various leading e-commerce marketplaces, reaching customers from different parts of the country and gaining valuable experience in understanding their needs.</p>
                <p>Having successfully sold more than 10,000 products and served over 6,000 unique customers, we continue to grow with the trust and support of our customers.</p>
                <p>Now, with our own online platform, cranzo.co.in, we are taking another important step towards building direct relationships with our customers and providing a more personalised shopping experience.</p>
            </article>
        </div>

        <article class="about-feature">
            <div>
                <p class="about-kicker"><i class="fa-solid fa-handshake" aria-hidden="true"></i> What makes Cranzo different</p>
                <h2>We believe in selling the right product, not just any product.</h2>
                <p>Choosing the right accessories matters for every vehicle owner. Customers often have questions about features, specifications, suitability, and usage before making a purchase. An incorrect product selection can lead to unnecessary returns, inconvenience, and wasted time.</p>
                <p>We understand the value of your time, and that is why we follow a customer-first approach.</p>
            </div>
            <ul class="about-steps">
                <li>
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <span>When you place an order, our sales executive may contact you to confirm your requirements and clarify product details before processing the order.</span>
                </li>
                <li>
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <span>This step helps us understand your expectations and make sure you receive the product you ordered.</span>
                </li>
                <li>
                    <i class="fa-solid fa-comments" aria-hidden="true"></i>
                    <span>You can contact our customer care team before ordering for features, specifications, availability, and suitability.</span>
                </li>
            </ul>
            <p class="about-quote">Because at Cranzo, your time matters as much as your satisfaction.</p>
        </article>

        <div class="about-section-head">
            <p class="about-kicker"><i class="fa-solid fa-list-ol" aria-hidden="true"></i> Our journey so far</p>
            <h2>Every milestone represents the trust our customers have placed in us</h2>
        </div>
        <ol class="about-timeline">
            <li>
                <strong>2016</strong>
                <span>Monit Enterprises was established, marking the beginning of our journey in the automotive accessories industry.</span>
            </li>
            <li>
                <strong>2021</strong>
                <span>Cranzo was launched as our dedicated car and bike accessories brand.</span>
            </li>
            <li>
                <strong>10,000+ products sold</strong>
                <span>Successfully served customers through various e-commerce platforms.</span>
            </li>
            <li>
                <strong>6,000+ unique customers</strong>
                <span>Built a growing customer base through our products and services.</span>
            </li>
            <li>
                <strong>Our own website</strong>
                <span>Launched cranzo.co.in to provide customers with a direct and personalised shopping experience.</span>
            </li>
        </ol>
        <p class="about-note">We are grateful to every customer who has been a part of our journey and helped us grow.</p>

        <article class="about-card about-vision">
            <p class="about-kicker"><i class="fa-solid fa-eye" aria-hidden="true"></i> Our vision</p>
            <h2>One of India's most trusted destinations for car and bike accessories</h2>
            <p>We aim to expand our product range, improve our services, and continuously enhance the shopping experience for our customers.</p>
            <p>With a target of reaching 1 lakh customers, we are committed to growing our business while maintaining the values that have guided us from the beginning.</p>
            <p>We want Cranzo to be the first name that comes to mind whenever someone thinks about buying quality automotive accessories.</p>
        </article>

        <div class="about-section-head">
            <p class="about-kicker"><i class="fa-solid fa-heart" aria-hidden="true"></i> Our commitment</p>
            <h2>Customers are at the heart of everything we do</h2>
            <p>A great shopping experience goes beyond placing an order and receiving a product. It is about understanding requirements, providing the right information, and helping customers decide with confidence.</p>
        </div>
        <div class="about-commit">
            <article>
                <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                <h3>Customer-first service</h3>
                <p>Your satisfaction is our priority.</p>
            </article>
            <article>
                <i class="fa-solid fa-user-group" aria-hidden="true"></i>
                <h3>Personalised assistance</h3>
                <p>We help you understand products before purchasing.</p>
            </article>
            <article>
                <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
                <h3>Product guidance</h3>
                <p>We provide relevant product information to help you make the right choice.</p>
            </article>
            <article>
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                <h3>Convenient shopping</h3>
                <p>A growing range of car and bike accessories in one place.</p>
            </article>
            <article>
                <i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i>
                <h3>Continuous improvement</h3>
                <p>We constantly work to improve our products and services.</p>
            </article>
        </div>

        <div class="info-cta">
            <div>
                <h2>Thank you for choosing Cranzo</h2>
                <p>From Monit Enterprises in 2016 to the launch and growth of Cranzo in 2021, our journey has been driven by passion, commitment, and customer trust. Your happiness is our priority.</p>
                <p class="about-sign">Cranzo – a brand by Monit Enterprises<br>Your vehicle. Our priority.</p>
            </div>
            <div class="info-cta-actions">
                <a class="info-btn" href="{{ url('/products') }}">Shop products</a>
                <a class="info-btn is-light" href="{{ url('/contact-us') }}">Contact the shop</a>
            </div>
        </div>
    </div>
</section>
@endsection
