<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->faqs() as $index => $faq) {
            $order = $index + 1;
            $payload = [
                'question' => $faq['question'],
                'answer' => $faq['answer'],
                'sort_order' => $order,
                'status' => 1,
                'updated_at' => now(),
            ];

            $updated = DB::table('faqs')->where('sort_order', $order)->update($payload);
            if ($updated === 0) {
                DB::table('faqs')->insert($payload + ['created_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        // Previous FAQ wording is not restored.
    }

    private function faqs(): array
    {
        return [
            [
                'question' => 'What is Cranzo?',
                'answer' => '<p>Cranzo is a brand of Monit Enterprises and a shop for car and bike accessories. Monit Enterprises was established in 2016. Cranzo was launched in 2021 for customers across India. You can shop on cranzo.co.in.</p>',
            ],
            [
                'question' => 'What does Cranzo help me with?',
                'answer' => '<p>Cranzo accessories are chosen to improve a vehicle’s appearance, comfort, protection, and everyday use. The aim is to help you buy the right product, not just any product.</p>',
            ],
            [
                'question' => 'Why might Cranzo call me after I order?',
                'answer' => '<p>After you place an order, a sales executive may contact you to confirm your requirements and clarify product details before the order is processed. That check is there so you receive the product you expected and spend less time on an unsuitable purchase.</p>',
            ],
            [
                'question' => 'What kinds of accessories does Cranzo sell?',
                'answer' => '<p>The range includes car covers, wheel accessories, wiper blades, floor mats, interior and exterior accessories, bike covers, bike horns, and other automotive essentials. The products listed on the website are the ones you can buy now.</p>',
            ],
            [
                'question' => 'How do I tell if a product suits my vehicle?',
                'answer' => '<p>Read the product title and description. Treat a product as suitable for your vehicle only when the page says so. If you are unsure, contact customer care before you order and ask about features, specifications, availability, and suitability.</p>',
            ],
            [
                'question' => 'Where can I read the product details?',
                'answer' => '<p>Open the product page. It shows the description, price, and the stock available for that item. Stock is checked again when you place the order.</p>',
            ],
            [
                'question' => 'How do I place an order?',
                'answer' => '<p>Add the product to your cart and open checkout. Enter the delivery details and choose cash on delivery or online payment. Both options are offered at checkout.</p>',
            ],
            [
                'question' => 'Which payment methods can I use?',
                'answer' => '<p>Checkout offers cash on delivery and online payment. The choices shown on the payment step are the ones available for that order.</p>',
            ],
            [
                'question' => 'How will I know the order was received?',
                'answer' => '<p>After a successful checkout you see an order confirmation. A sales executive may also contact you to confirm the requirement and product details before processing.</p>',
            ],
            [
                'question' => 'Can I cancel an order?',
                'answer' => '<p>Contact Cranzo with your order number if you want to ask about cancelling an order. Mention the order number so the shop can find it.</p>',
            ],
            [
                'question' => 'How long does delivery take?',
                'answer' => '<p>Delivery time depends on your address and the courier. Cranzo does not promise one delivery time for every location. Use the details given with your order for that shipment.</p>',
            ],
            [
                'question' => 'How can I follow my order?',
                'answer' => '<p>When a tracking update is available, it is sent to the contact details on the order. If you are signed in, you can also open the order from your account.</p>',
            ],
            [
                'question' => 'Do you deliver across India?',
                'answer' => '<p>Cranzo serves car and bike owners across India. Whether a particular address can be delivered is confirmed when you check out.</p>',
            ],
            [
                'question' => 'Can I return a product?',
                'answer' => '<p>Cranzo offers a 7-day return and exchange policy from the day you receive the product. Read the Returns &amp; Exchange page and contact Cranzo with your order number. The shop also tries to avoid an unnecessary return by helping you confirm the right product before the order is processed.</p>',
            ],
            [
                'question' => 'What if the item is damaged or not what I ordered?',
                'answer' => '<p>Contact customer care within 7 days of delivery with your order number, a short description of the problem, and photographs of the item and packing. The shop will use those details to look at the order.</p>',
            ],
            [
                'question' => 'When is a refund paid?',
                'answer' => '<p>An approved refund follows the payment method used for the order. How long the amount takes to appear depends on the bank or payment provider. Contact the shop with your order number if you have already asked about a refund.</p>',
            ],
            [
                'question' => 'Do I need an account to buy?',
                'answer' => '<p>You can check out as a guest with your name, mobile number, and delivery address. An account is useful later if you want to see your orders and payments in one place.</p>',
            ],
            [
                'question' => 'How do I contact Cranzo?',
                'answer' => '<p>Use the Contact Us page. Customer care can explain features, specifications, availability, and suitability before you place an order. Include an order number if your message is about an order you have already placed.</p>',
            ],
        ];
    }
};
