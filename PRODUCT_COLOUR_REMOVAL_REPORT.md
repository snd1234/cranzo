# Product colour removal

Colour selection is hidden from the shop and from normal product management. The `colors` and `product_details` tables, their columns, and the existing colour rows were not changed.

## Files inspected

- `resources/views/product_detail.blade.php`
- `resources/views/products.blade.php`
- `resources/views/partials/product_card.blade.php`
- `resources/views/cart.blade.php`
- `resources/views/checkout.blade.php`
- `resources/views/account/order.blade.php`
- `resources/views/admin/partials/product_fields.blade.php`
- `resources/views/admin/view_product.blade.php`
- `resources/views/layout/admin.blade.php`
- `public/front/js/shop.js`
- `app/Http/Controllers/HomeController.php`
- `app/Http/Controllers/CartController.php`
- `app/Http/Requests/Admin/ProductRequest.php`
- `app/Services/ProductCatalog.php`
- `app/Services/CheckoutQuote.php`
- `app/Services/Inventory.php`
- `app/Services/OrderWriter.php`

## Files modified

- `resources/views/product_detail.blade.php`
- `resources/views/products.blade.php`
- `resources/views/cart.blade.php`
- `resources/views/admin/partials/product_fields.blade.php`
- `resources/views/admin/view_product.blade.php`
- `resources/views/layout/admin.blade.php`
- `app/Http/Controllers/HomeController.php`
- `app/Http/Controllers/CartController.php`
- `app/Http/Requests/Admin/ProductRequest.php`
- `app/Services/ProductCatalog.php`
- `app/Services/CheckoutQuote.php`
- `app/Services/Inventory.php`

## Frontend locations hidden

- Product detail colour buttons and the hidden colour field.
- Catalogue colour filter.
- Cart colour name.
- Product cards, checkout, order history, and invoices did not show a colour name.

## Admin locations hidden

- Colour dropdown removed from add and edit product forms.
- Stock is edited as a quantity only. Existing stock rows keep their stored colour id.
- Product view no longer prints colour names.
- Colors menu link removed from the admin sidebar. The colour routes and records remain.

## Backend validation

- New products require a stock quantity and do not require a colour choice.
- Editing a product updates the existing stock quantities and does not write a new colour or clear `color_id`.
- A new stock row, when one must be created, stores an existing colour id internally because `product_details.color_id` cannot be null. That id is not shown.
- Add to cart ignores a posted colour. Cart lines are stored with `color_id` null.
- Listing ignores a `color` query parameter. Price, category, subcategory, stock, sort, and search are unchanged.

## Cart and checkout

- Stock shown and checked is the total quantity for the product.
- Deduction without a colour uses the existing stock rows in order and records the row's stored colour id on the stock movement. It does not delete colour rows.
- Older cart lines that still have a colour id are cleared the next time the quantity is updated.

## Database

- No table, column, or colour record was deleted or renamed.
- Orders and invoices were not rewritten.

## Tests

- Product page `http://127.0.0.1:8000/product-detail/cranzo-bike-body-cover-for-hero-glamour-fi-2` no longer shows Colour, Black, or Beige.
- Catalogue filters no longer include Colour.
- `vendor/bin/phpunit tests/Feature/RazorpayPaymentTest.php tests/Feature/CustomerAccountTest.php` was run after the change.

## Remaining dependency

`product_details.color_id` is required by the existing table. New stock rows still store one existing colour id so the insert succeeds. Customers and the product form cannot choose or see it. The standalone colour admin pages are still reachable by their old URLs, but they are not linked in the menu.
