@extends('layout.app')

@section('content')
<section class="about-hero">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <nav class="about-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>Terms &amp; Conditions</span>
        </nav>
        <p class="about-kicker">Cranzo by Monit Enterprises</p>
        <h1>Terms &amp; Conditions</h1>
        <p>Welcome to <a href="https://cranzo.co.in/">Cranzo</a>, operated by Monit Enterprises. These Terms &amp; Conditions govern your access to and use of our website and the purchase of products offered through our platform.</p>
    </div>
</section>
<section class="about-page policy-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <p class="policy-lead">By accessing, browsing, registering on, or purchasing from our website, you agree to comply with these Terms &amp; Conditions. Please read them carefully before using our services. If you do not agree with any part of these terms, please discontinue using our website.</p>
        <div class="policy-board">
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-store" aria-hidden="true"></i> The shop</p>
                <h2>About Cranzo</h2>
                <p>Cranzo is a brand operated by Monit Enterprises, offering a range of car and bike accessories to customers across India.</p>
                <p>Our website provides customers with an online platform to explore products, place orders, make payments, and receive customer support.</p>
                <p>We reserve the right to modify, update, or discontinue any part of our website or services at our discretion, subject to applicable laws.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-user-check" aria-hidden="true"></i> Who can use the site</p>
                <h2>Eligibility to use the website</h2>
                <p>By using our website, you confirm that:</p>
                <ul>
                    <li>You are legally competent to enter into a binding agreement under applicable Indian laws.</li>
                    <li>The information provided by you is accurate, complete, and up to date.</li>
                    <li>You will use the website only for lawful purposes.</li>
                    <li>You will not misuse our website or interfere with its functionality or security.</li>
                </ul>
                <p>If you are using the website on behalf of another individual or organisation, you confirm that you are authorised to do so.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-box-open" aria-hidden="true"></i> Catalogue</p>
                <h2>Product information and descriptions</h2>
                <p>At Cranzo, we make reasonable efforts to display accurate product descriptions, specifications, images, prices, and other relevant information.</p>
                <ul>
                    <li>Product images are for illustrative purposes and actual products may have minor variations in appearance, colour, packaging, or presentation.</li>
                    <li>Product specifications and features may be updated by manufacturers or suppliers.</li>
                    <li>Product availability may change without prior notice.</li>
                    <li>We encourage customers to read the product descriptions and specifications carefully before placing an order.</li>
                </ul>
                <p>If you have any questions regarding a product, you may contact our customer support team before purchasing.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-comments" aria-hidden="true"></i> Choosing a product</p>
                <h2>Product suitability and customer assistance</h2>
                <p>We understand the importance of selecting suitable accessories for your vehicle.</p>
                <p>Our customer support team is available to help customers understand product specifications, features, and suitability before purchasing.</p>
                <p>After an order is placed, our sales executive may contact you using the registered mobile number to confirm order details and clarify any relevant product-related requirements.</p>
                <p>This process helps us understand your expectations, minimise avoidable mistakes, and provide a better shopping experience.</p>
                <p>Customers are encouraged to contact us before placing an order if they require additional product information.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-regular fa-user" aria-hidden="true"></i> Accounts</p>
                <h2>Account registration and security</h2>
                <p>Certain features of our website may require you to create a customer account.</p>
                <p>When registering, you agree to:</p>
                <ul>
                    <li>Provide accurate and complete personal information.</li>
                    <li>Keep your login credentials confidential.</li>
                    <li>Update your account information whenever necessary.</li>
                    <li>Notify us if you suspect unauthorised access to your account.</li>
                </ul>
                <p>You are responsible for activities carried out through your account, subject to applicable laws.</p>
                <p>We reserve the right to suspend or restrict accounts involved in fraudulent, abusive, or unlawful activities.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i> Checkout</p>
                <h2>Pricing and payment</h2>
                <p>All product prices displayed on our website are in Indian Rupees (INR), unless otherwise specified.</p>
                <p>We make reasonable efforts to ensure that pricing information is accurate. However, errors may occasionally occur due to technical or other reasons.</p>
                <p>We reserve the right to correct pricing errors and update product prices, subject to applicable laws.</p>
                <h3>Available payment methods</h3>
                <p>Depending on availability, customers may be able to pay through:</p>
                <ul>
                    <li>Credit cards</li>
                    <li>Debit cards</li>
                    <li>UPI</li>
                    <li>Net banking</li>
                    <li>Other supported online payment methods</li>
                    <li>Cash on delivery (COD)</li>
                </ul>
                <p>Online payments are processed through authorised third-party payment service providers, such as Razorpay.</p>
                <p>Cranzo does not intend to store sensitive payment credentials such as card CVV numbers, UPI PINs, or banking passwords.</p>
                <p>An order requiring online payment will be processed subject to successful payment confirmation.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-receipt" aria-hidden="true"></i> Orders</p>
                <h2>Order placement and confirmation</h2>
                <p>Placing an order on our website constitutes an offer to purchase the selected products.</p>
                <p>After receiving your order, we may send an order acknowledgement through email, SMS, or other available communication channels.</p>
                <p>Our team may also contact you to confirm order details before processing or dispatching your order.</p>
                <p>An order acknowledgement does not necessarily mean that the order has been finally accepted. Order acceptance and processing remain subject to product availability, payment confirmation where applicable, and other necessary verification.</p>
                <p>We reserve the right to cancel or decline an order in circumstances such as:</p>
                <ul>
                    <li>Product unavailability.</li>
                    <li>Incorrect pricing or listing information.</li>
                    <li>Suspected fraudulent or unauthorised transactions.</li>
                    <li>Incomplete or incorrect customer information.</li>
                    <li>Delivery restrictions.</li>
                    <li>Other legitimate business or operational reasons, subject to applicable laws.</li>
                </ul>
                <p>If an order is cancelled after successful online payment, the applicable refund will be initiated according to our Refund Policy and the payment provider’s processing timelines.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-ban" aria-hidden="true"></i> Cancellation</p>
                <h2>Order cancellation</h2>
                <p>Customers may request cancellation of an order by contacting our customer support team.</p>
                <p>Cancellation requests will be considered based on the current order processing and dispatch status.</p>
                <p>Once an order has been dispatched or handed over to the delivery partner, cancellation may no longer be possible. Contact Cranzo with your order number if you want to ask about a cancellation.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-truck" aria-hidden="true"></i> Delivery</p>
                <h2>Shipping and delivery</h2>
                <p>Cranzo aims to deliver products to the shipping address provided by customers during checkout.</p>
                <p>Delivery timelines are estimates and may vary depending on:</p>
                <ul>
                    <li>Customer location.</li>
                    <li>Product availability.</li>
                    <li>Courier and logistics partner operations.</li>
                    <li>Weather conditions.</li>
                    <li>Public holidays.</li>
                    <li>Other unforeseen circumstances.</li>
                </ul>
                <p>Customers are responsible for providing accurate shipping details and ensuring that someone is available to receive the delivery.</p>
                <p>Cranzo will not be responsible for delays caused by circumstances beyond our reasonable control, subject to applicable consumer protection laws.</p>
                <p>For additional information, please refer to our <a href="{{ url('/shipping-delivery') }}">Shipping &amp; Delivery</a> page.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Returns</p>
                <h2>Returns, exchanges, and refunds</h2>
                <p>We aim to provide customers with a satisfactory shopping experience.</p>
                <p>If you receive a damaged, defective, incorrect, or otherwise eligible product, you may request a return, replacement, or refund within 7 days of delivery, in accordance with our <a href="{{ url('/returns-exchange') }}">Returns &amp; Exchange</a> page.</p>
                <p>All return and exchange requests are subject to the applicable eligibility conditions and verification process.</p>
                <p>Customers are encouraged to review that page before placing an order.</p>
                <p>Nothing in these Terms &amp; Conditions limits any mandatory consumer rights available under applicable Indian laws.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-handshake" aria-hidden="true"></i> Your use</p>
                <h2>Customer responsibilities</h2>
                <p>When using our website, you agree not to:</p>
                <ul>
                    <li>Provide false, misleading, or inaccurate information.</li>
                    <li>Place fraudulent or unauthorised orders.</li>
                    <li>Use the website for unlawful purposes.</li>
                    <li>Attempt to access restricted website areas without authorisation.</li>
                    <li>Interfere with website operations or security.</li>
                    <li>Upload harmful software, malicious code, or unauthorised content.</li>
                    <li>Copy, reproduce, or misuse website content without permission.</li>
                </ul>
                <p>We reserve the right to take appropriate action against activities that violate these terms or applicable laws.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-regular fa-copyright" aria-hidden="true"></i> Our content</p>
                <h2>Intellectual property rights</h2>
                <p>All content available on the Cranzo website, including text and descriptions, product images and photographs, logos and brand elements, graphics and designs, website layout and content, and other original materials, is owned by or licensed to Monit Enterprises, unless otherwise stated.</p>
                <p>You may not reproduce, distribute, modify, publish, or commercially use our website content without prior written permission.</p>
                <p>Unauthorised use of our intellectual property may result in legal action under applicable laws.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Other services</p>
                <h2>Third-party services and links</h2>
                <p>Our website may contain links to third-party websites or services, including payment gateways, logistics providers, and other external platforms.</p>
                <p>These third-party services operate independently and may have their own terms, conditions, and privacy policies.</p>
                <p>Cranzo is not responsible for the content, availability, or independent practices of third-party websites.</p>
                <p>Customers are encouraged to review the relevant terms and policies before using external services.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i> Liability</p>
                <h2>Limitation of liability</h2>
                <p>Cranzo makes reasonable efforts to maintain accurate product information, website availability, and reliable customer support.</p>
                <p>However, to the extent permitted by applicable law, Cranzo shall not be responsible for:</p>
                <ul>
                    <li>Temporary website interruptions or technical issues.</li>
                    <li>Delays caused by third-party service providers.</li>
                    <li>Unavailability of products.</li>
                    <li>Minor product variations consistent with the product description.</li>
                    <li>Losses arising from inaccurate information provided by customers.</li>
                    <li>Unauthorised access resulting from circumstances beyond our reasonable control.</li>
                </ul>
                <p>Nothing in this section excludes or limits liability that cannot legally be excluded or limited under applicable Indian laws, including statutory consumer rights.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-file-shield" aria-hidden="true"></i> Responsibility</p>
                <h2>Indemnification</h2>
                <p>You agree to be responsible for losses, claims, or expenses arising from your unlawful use of the website, violation of these Terms &amp; Conditions, or infringement of third-party rights, to the extent permitted by applicable law.</p>
                <p>This provision does not affect any rights or remedies available to customers under applicable consumer protection laws.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Privacy</p>
                <h2>Privacy and personal information</h2>
                <p>Your use of our website is also governed by our <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.</p>
                <p>We collect and process personal information for purposes such as:</p>
                <ul>
                    <li>Processing orders.</li>
                    <li>Managing customer accounts.</li>
                    <li>Delivering products.</li>
                    <li>Providing customer support.</li>
                    <li>Processing payments and refunds.</li>
                    <li>Improving our website and services.</li>
                </ul>
                <p>For complete details about how we collect, use, and protect your information, please read the Privacy Policy.</p>
            </article>
            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-pen" aria-hidden="true"></i> Updates</p>
                <h2>Changes to these Terms &amp; Conditions</h2>
                <p>Monit Enterprises reserves the right to modify or update these Terms &amp; Conditions from time to time.</p>
                <p>Any changes will be published on this page along with an updated effective date.</p>
                <p>Your continued use of our website after such changes are published will be subject to the updated terms, to the extent permitted by applicable law.</p>
                <p>We encourage customers to review this page periodically.</p>
            </article>
            <article class="about-card policy-span">
                <p class="about-kicker"><i class="fa-solid fa-landmark" aria-hidden="true"></i> Law</p>
                <h2>Governing law and jurisdiction</h2>
                <p>These Terms &amp; Conditions shall be governed by and interpreted in accordance with the laws of India.</p>
                <p>Any disputes arising from the use of our website or purchase of products shall be subject to the jurisdiction of the competent courts in accordance with applicable Indian laws.</p>
                <p>Nothing in this section limits any consumer’s statutory right to seek remedies before an appropriate consumer dispute redressal commission or other competent authority.</p>
            </article>
        </div>

        <div class="policy-contact-block">
            <div>
                <p class="about-kicker"><i class="fa-solid fa-phone" aria-hidden="true"></i> Questions about these terms</p>
                <h2>Contact us</h2>
                <p>If you have any questions, concerns, or require assistance regarding these Terms &amp; Conditions, please contact us. Our customer support team will be happy to assist you.</p>
            </div>
            <div class="contact-details">
                <div class="contact-detail">
                    <span class="contact-icon"><i class="fa-solid fa-store" aria-hidden="true"></i></span>
                    <span><strong>Business</strong><span>Monit Enterprises</span></span>
                </div>
                <div class="contact-detail">
                    <span class="contact-icon"><i class="fa-solid fa-tag" aria-hidden="true"></i></span>
                    <span><strong>Brand</strong><span>Cranzo</span></span>
                </div>
                <a class="contact-detail" href="https://cranzo.co.in/">
                    <span class="contact-icon"><i class="fa-solid fa-globe" aria-hidden="true"></i></span>
                    <span><strong>Website</strong><span>cranzo.co.in</span></span>
                </a>
                <a class="contact-detail" href="mailto:support@cranzo.co.in">
                    <span class="contact-icon"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
                    <span><strong>Email</strong><span>support@cranzo.co.in</span></span>
                </a>
                <a class="contact-detail" href="tel:+918800923571">
                    <span class="contact-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                    <span><strong>Contact number</strong><span>+91 88009 23571</span></span>
                </a>
            </div>
        </div>
        <p class="policy-sign">Thank you for shopping with Cranzo. We appreciate your trust and support. At Cranzo, we are committed to making your shopping experience convenient, reliable, and customer-friendly.</p>
        <p class="policy-sign"><strong>Cranzo – a brand by Monit Enterprises</strong><br>Your vehicle. Our priority.</p>
    </div>
</section>
@endsection
