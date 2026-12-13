@extends('layout.app')

@section('content')
<section class="about-hero">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <nav class="about-crumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <span>Privacy Policy</span>
        </nav>
        <p class="about-kicker">Cranzo by Monit Enterprises</p>
        <h1>Privacy Policy</h1>
        <p>Welcome to <a href="https://cranzo.co.in/">Cranzo</a>, operated by Monit Enterprises. Your privacy and trust are important to us. We are committed to protecting your personal information and ensuring that your shopping experience with us is safe, secure, and convenient.</p>
    </div>
</section>
<section class="about-page policy-page">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <p class="policy-lead">This Privacy Policy explains how we collect, use, store, disclose, and protect your personal information when you visit our website, create an account, purchase products, or communicate with our customer support team. By accessing or using our website, you agree to the practices described here.</p>
        <div class="policy-board">
            <article class="about-card policy-span">
                <p class="about-kicker"><i class="fa-solid fa-folder-open" aria-hidden="true"></i> Information we collect</p>
                <h2>What we may collect</h2>
                <p>When you visit or use our website, we may collect certain personal and non-personal information to provide you with a better shopping experience.</p>
                <div class="policy-split">
                    <div>
                        <h3>Personal information</h3>
                        <p>We may collect the following information when you register, place an order, or contact us:</p>
                        <ul>
                            <li>Full name</li>
                            <li>Mobile number</li>
                            <li>Email address</li>
                            <li>Billing address</li>
                            <li>Shipping or delivery address</li>
                            <li>Order and purchase details</li>
                            <li>Communication and customer support history</li>
                            <li>Other information voluntarily provided by you</li>
                        </ul>
                    </div>
                    <div>
                        <h3>Payment information</h3>
                        <p>When you make a purchase through our website, payments may be processed through secure third-party payment gateways such as Razorpay or other available payment service providers.</p>
                        <p>We may receive payment-related information such as:</p>
                        <ul>
                            <li>Payment transaction ID</li>
                            <li>Payment status</li>
                            <li>Payment method</li>
                            <li>Order payment confirmation</li>
                            <li>Refund or transaction reference details</li>
                        </ul>
                        <p>Your sensitive payment credentials, such as complete card details, CVV, UPI PIN, or banking passwords, are not intended to be stored by Cranzo. Such information is handled by the respective payment service provider.</p>
                    </div>
                    <div>
                        <h3>Technical and usage information</h3>
                        <p>We may automatically collect certain information when you browse our website, including:</p>
                        <ul>
                            <li>IP address</li>
                            <li>Browser type and version</li>
                            <li>Device information</li>
                            <li>Operating system</li>
                            <li>Website pages visited</li>
                            <li>Date and time of visits</li>
                            <li>Cookies and browsing activity</li>
                        </ul>
                        <p>This information helps us understand website usage, improve performance, and provide a better user experience.</p>
                    </div>
                </div>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-list-check" aria-hidden="true"></i> Use</p>
                <h2>How we use your information</h2>
                <p>We collect and use your personal information for legitimate business purposes, including:</p>
                <ul>
                    <li>Processing and confirming your orders.</li>
                    <li>Delivering products to your specified address.</li>
                    <li>Contacting you regarding order confirmation and delivery.</li>
                    <li>Providing customer support and product-related assistance.</li>
                    <li>Sharing updates about order status, payments, and refunds.</li>
                    <li>Responding to your questions, complaints, and enquiries.</li>
                    <li>Improving our website, products, and services.</li>
                    <li>Preventing fraudulent transactions and unauthorised activities.</li>
                    <li>Sending promotional offers and updates where permitted and applicable consent has been obtained.</li>
                    <li>Complying with applicable legal and regulatory requirements.</li>
                </ul>
                <p>We use your information only for relevant purposes connected with providing and improving our services.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-headset" aria-hidden="true"></i> Support</p>
                <h2>Customer support and order confirmation</h2>
                <p>At Cranzo, customer satisfaction is our priority.</p>
                <p>We believe that customers should have the right information before purchasing a product. Therefore, our sales or customer support executives may contact you using the mobile number or email address provided during checkout.</p>
                <p>We may contact you for:</p>
                <ul>
                    <li>Confirming your order details.</li>
                    <li>Clarifying product-related requirements.</li>
                    <li>Providing additional product information.</li>
                    <li>Confirming delivery-related details.</li>
                    <li>Informing you about order processing or dispatch.</li>
                    <li>Assisting with product enquiries and customer support.</li>
                </ul>
                <p>These communications help us process your orders efficiently and provide a smoother shopping experience.</p>
                <p>You may also contact our customer support team before placing an order to clarify product specifications and other relevant information.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-share-nodes" aria-hidden="true"></i> Sharing</p>
                <h2>Sharing of personal information</h2>
                <p>We respect your privacy and do not sell or rent your personal information to third parties.</p>
                <p>However, we may share relevant information with trusted third-party service providers when necessary to operate our business and fulfil your orders.</p>
                <ul>
                    <li><strong>Payment gateway providers.</strong> To securely process online payments, refunds, and payment-related transactions.</li>
                    <li><strong>Delivery and logistics partners.</strong> To deliver your purchased products to the specified address.</li>
                    <li><strong>Technology and hosting providers.</strong> To host, maintain, secure, and operate our website and related services.</li>
                    <li><strong>Communication service providers.</strong> To send order confirmations, notifications, emails, and other service-related communications.</li>
                    <li><strong>Legal and regulatory authorities.</strong> When disclosure is required by applicable laws, regulations, legal proceedings, or lawful government requests.</li>
                </ul>
                <p>We aim to ensure that third parties receiving your information use it only for the relevant services they provide.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-cookie-bite" aria-hidden="true"></i> Cookies</p>
                <h2>Cookies and tracking technologies</h2>
                <p>Our website may use cookies and similar technologies to improve your browsing experience. Cookies are small text files stored on your device when you visit a website.</p>
                <p>We may use cookies to:</p>
                <ul>
                    <li>Remember your shopping cart.</li>
                    <li>Maintain your login session.</li>
                    <li>Improve website functionality.</li>
                    <li>Understand website traffic and visitor behaviour.</li>
                    <li>Remember certain user preferences.</li>
                    <li>Improve website performance and security.</li>
                </ul>
                <p>You can manage or disable cookies through your browser settings. However, disabling certain cookies may affect some website features, including login and shopping cart functionality.</p>
                <p>Where required, we will seek consent for cookies and similar technologies.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Security</p>
                <h2>Data security</h2>
                <p>Protecting your personal information is important to us.</p>
                <p>We take reasonable technical and organisational measures to protect the information collected through our website against unauthorised access, misuse, alteration, disclosure, or loss.</p>
                <p>Our security practices may include:</p>
                <ul>
                    <li>Secure website connections using HTTPS.</li>
                    <li>Access restrictions for authorised personnel.</li>
                    <li>Secure payment processing through third-party payment providers.</li>
                    <li>Appropriate website and server security measures.</li>
                    <li>Monitoring and handling of potential security issues.</li>
                </ul>
                <p>Although we make reasonable efforts to protect your information, no method of online transmission or electronic storage can be guaranteed to be completely secure.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-regular fa-clock" aria-hidden="true"></i> Retention</p>
                <h2>Data retention</h2>
                <p>We retain your personal information only for as long as reasonably necessary to fulfil the purposes described in this Privacy Policy.</p>
                <p>Certain information may be retained for longer periods where required for:</p>
                <ul>
                    <li>Order and transaction records.</li>
                    <li>Accounting and taxation requirements.</li>
                    <li>Legal and regulatory compliance.</li>
                    <li>Resolving customer disputes.</li>
                    <li>Preventing fraud and misuse.</li>
                    <li>Establishing or defending legal claims.</li>
                </ul>
                <p>When personal information is no longer required, we will take appropriate steps to delete or securely dispose of it, subject to applicable legal requirements.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> Your rights</p>
                <h2>Your privacy rights</h2>
                <p>We respect your rights regarding your personal information.</p>
                <p>Subject to applicable laws, you may:</p>
                <ul>
                    <li>Request information about the personal data we hold about you.</li>
                    <li>Request correction of inaccurate or incomplete information.</li>
                    <li>Request deletion of personal information where legally permissible.</li>
                    <li>Withdraw consent for activities based on your consent.</li>
                    <li>Opt out of promotional emails or marketing communications.</li>
                    <li>Raise concerns or complaints regarding the use of your personal information.</li>
                </ul>
                <p>To exercise these rights, contact us using the details below.</p>
                <p>Please note that certain information may need to be retained where required by law or for legitimate business and legal purposes.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Other sites</p>
                <h2>Third-party websites and services</h2>
                <p>Our website may contain links to third-party websites, payment gateways, or other external services.</p>
                <p>These websites and services operate independently and may have their own privacy policies and terms of use.</p>
                <p>Cranzo is not responsible for the privacy practices, content, or security of third-party websites.</p>
                <p>We recommend reviewing the relevant privacy policies before sharing your personal information with any external website or service.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-child-reaching" aria-hidden="true"></i> Children</p>
                <h2>Children’s privacy</h2>
                <p>Our website and services are intended for general customers and are not knowingly designed to collect personal information directly from children under the age of 18 without appropriate authorisation where required by law.</p>
                <p>If we become aware that personal information has been collected from a child in circumstances that violate applicable laws, we will take appropriate steps to address the issue.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-regular fa-envelope" aria-hidden="true"></i> Offers</p>
                <h2>Marketing and promotional communications</h2>
                <p>We may occasionally send you information about new products, offers, discounts, promotions, and other updates from Cranzo, where permitted by applicable law and based on the required consent.</p>
                <p>You can opt out of promotional communications at any time by:</p>
                <ul>
                    <li>Using the unsubscribe link in promotional emails, where available.</li>
                    <li>Contacting our customer support team.</li>
                    <li>Following the available opt-out instructions in our communications.</li>
                </ul>
                <p>Please note that even if you opt out of promotional communications, we may still send essential service-related messages regarding your orders, payments, deliveries, refunds, or customer support requests.</p>
            </article>

            <article class="about-card">
                <p class="about-kicker"><i class="fa-solid fa-pen" aria-hidden="true"></i> Updates</p>
                <h2>Changes to this Privacy Policy</h2>
                <p>Cranzo reserves the right to update or modify this Privacy Policy from time to time to reflect changes in our business practices, website functionality, technology, or applicable laws and regulations.</p>
                <p>Any changes will be published on this page with an updated effective date.</p>
                <p>We encourage you to review this page periodically to stay informed about how we protect your personal information.</p>
            </article>
        </div>

        <div class="policy-contact-block">
            <div>
                <p class="about-kicker"><i class="fa-solid fa-phone" aria-hidden="true"></i> Privacy questions</p>
                <h2>Contact us</h2>
                <p>If you have any questions, concerns, requests, or complaints regarding this Privacy Policy or the handling of your personal information, please contact us. We will make reasonable efforts to review and respond within the time prescribed under applicable laws.</p>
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

        <p class="policy-sign">Thank you for trusting Cranzo. Your trust and satisfaction are important to us. We are committed to providing a convenient and secure shopping experience while respecting and protecting your privacy.</p>
        <p class="policy-sign"><strong>Cranzo – a brand by Monit Enterprises</strong><br>Your vehicle. Our priority.</p>
    </div>
</section>
@endsection
