<?php
// Template inputs supplied by the controller or parent component.
/** @var string $error */
/** @var int $totalQuantity */
/** @var array<array-key, mixed> $items */
/** @var mixed $deliveryAddress */
/** @var float $subtotal */
/** @var mixed $shipping */
/** @var mixed $total */
/** @var bool $canCheckout */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Secure Checkout | PureVia</title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/header.css">
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/search.css">
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/checkout.css">
    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/footer.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Responsive adjustments -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/delivery-map.css?v=<?= filemtime((PROJECT_ROOT . '/assets/css/delivery-map.css')) ?>">
</head>

<body>

<?php include (PROJECT_ROOT . '/app/Controllers/partials/header.php'); ?>

<main class="pv-checkout">

    <div class="pv-checkout-container">

        <header class="pv-checkout-heading">
            <div>
                <p class="pv-checkout-eyebrow">SECURE CHECKOUT</p>
                <h1>Complete your order</h1>
            </div>

            <a href="<?= BASE_URL ?>/cart.php"
               class="pv-checkout-back">
                <i class="fa-solid fa-chevron-left"></i>
                Back to bag
            </a>
        </header>

        <?php if ($error !== ''): ?>
            <div class="pv-checkout-error">
                <?= checkoutEsc($error) ?>
            </div>
        <?php endif; ?>

        <form id="pvCheckoutForm"
              action="<?= BASE_URL ?>/actions/checkout/place_order.php"
              method="POST"
              novalidate
              class="pv-checkout-layout">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= checkoutEsc($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="checkout_token" value="<?= checkoutEsc($_SESSION['checkout_token']) ?>">

            <div class="pv-checkout-left">

                <!-- PRODUCTS ORDERED -->
                <section class="pv-checkout-card">

                    <div class="pv-checkout-card-heading">
                        <div>
                            <p class="pv-checkout-label">YOUR ORDER</p>
                            <h2>Products Ordered</h2>
                        </div>

                        <span class="pv-checkout-muted">
                            <?= $totalQuantity ?>
                            <?= $totalQuantity === 1 ? 'item' : 'items' ?>
                        </span>
                    </div>

                    <div class="pv-checkout-products-table">
                    <?php if ($items): ?>
                        <div class="pv-checkout-product-columns" aria-hidden="true">
                            <span></span>
                            <span></span>
                            <span>Unit Price</span>
                            <span>Quantity</span>
                            <span>Item Subtotal</span>
                        </div>
                    <?php endif; ?>
                    <div class="pv-checkout-products" tabindex="0" aria-label="Products ordered">

                        <?php foreach ($items as $item): ?>
                            <?php
                                $quantity = (int) $item['quantity'];
                                $lineTotal = (float) $item['price'] * $quantity;
                                $image = checkoutImage(
                                    $item['primary_image'] ?: $item['image']
                                );
                            ?>

                            <article class="pv-checkout-product">

                                <div class="pv-checkout-product-image">
                                    <img
                                        src="<?= checkoutEsc($image) ?>"
                                        alt="<?= checkoutEsc($item['product_name']) ?>"
                                        loading="lazy"
                                        data-image-fallback="<?= BASE_URL ?>/assets/images/products/default-product.svg"
                                    >

                                </div>

                                <div class="pv-checkout-product-info">
                                    <span class="pv-product-brand">
                                        PUREVIA
                                    </span>

                                    <strong>
                                        <?= checkoutEsc($item['product_name']) ?>
                                    </strong>

                                    <small>
                                        <?php if (trim((string) ($item['variant_label'] ?? '')) !== ''): ?>
                                            <?= checkoutEsc($item['variant_label']) ?> &middot;
                                        <?php endif; ?>
                                        <?= checkoutEsc($item['size_capacity']) ?>
                                    </small>
                                </div>

                                <span class="pv-checkout-unit-price" aria-label="Unit price">
                                    <?= peso((float) $item['price']) ?>
                                </span>

                                <span class="pv-checkout-product-quantity" aria-label="Quantity">
                                    <?= $quantity ?>
                                </span>

                                <strong class="pv-checkout-product-price" aria-label="Item subtotal">
                                    <?= peso($lineTotal) ?>
                                </strong>

                            </article>

                        <?php endforeach; ?>

                        <?php if (!$items): ?>
                            <p class="pv-checkout-muted">
                                No available products selected.
                            </p>
                        <?php endif; ?>

                    </div>
                    </div>

                </section>

                <!-- DELIVERY ADDRESS -->
                <section class="pv-checkout-card">
                    <div class="pv-checkout-card-heading">
                        <div><p class="pv-checkout-label">DELIVERY</p><h2>Delivery Address</h2></div>
                    </div>
                    <div class="pv-address-editor" id="pvAddressEditor">
                        <div class="pv-delivery-intro"><strong>Delivery details for this order</strong><p>Enter the address where you want this order delivered.</p></div>
                        <input type="hidden" name="recipient_name" id="pvRecipientName" value="">
                        <input type="hidden" name="address_line2" id="pvDelivery_address_line2" value="">
                        <div class="pv-delivery-grid">
                            <label>First Name<input type="text" id="pvRecipientFirstName" value="" maxlength="100" autocomplete="given-name" required></label>
                            <label>Last Name<input type="text" id="pvRecipientLastName" value="" maxlength="100" autocomplete="family-name" required></label>
                            <label>Phone Number<input type="tel" name="recipient_phone" id="pvRecipientPhone" value="" maxlength="30" placeholder="+63 9XX XXX XXXX" autocomplete="tel" required></label>
                            <label>Postal Code<input type="text" name="postal_code" id="pvDelivery_postal_code" value="" maxlength="20" autocomplete="postal-code" required></label>
                            <label class="pv-delivery-full">Country<select name="country" id="pvDelivery_country" autocomplete="country-name" required><option value="Philippines">Philippines</option><?php if (!empty($deliveryAddress['country']) && $deliveryAddress['country'] !== 'Philippines'): ?><option value="<?= checkoutEsc($deliveryAddress['country']) ?>"><?= checkoutEsc($deliveryAddress['country']) ?></option><?php endif; ?></select></label>
                            <label>Region<select id="pvDelivery_region" required disabled><option value="">Select region</option></select></label>
                            <?php foreach (['province'=>'Province','city'=>'City / Municipality','barangay'=>'Barangay'] as $field=>$label): ?>
                                <label><?= checkoutEsc($label) ?><select name="<?= $field ?>" id="pvDelivery_<?= $field ?>" required disabled><option value="">Select <?= checkoutEsc(strtolower($label)) ?></option></select></label>
                            <?php endforeach; ?>
                            <label class="pv-delivery-full pv-street-field">Street Address<textarea name="shipping_address" id="pvShippingAddress" rows="3" maxlength="255" placeholder="House or unit number, building, and street" autocomplete="address-line1" required></textarea></label>
                        </div>
                        <?php if ($deliveryAddress): ?>
                            <label class="pv-use-saved-address"><input type="checkbox" id="pvUseSavedAddress">Use my saved account address</label>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- PAYMENT METHOD -->
                <section class="pv-checkout-card">

                    <div class="pv-checkout-card-heading">
                        <div>
                            <p class="pv-checkout-label">PAYMENT</p>
                            <h2>Payment Method</h2>
                        </div>
                    </div>

                    <div class="pv-payment-options">

                        <label class="pv-payment-option selected">
                            <input type="radio" name="payment_method" value="cod" checked>
                            <span class="pv-payment-icon">COD</span>
                            <span class="pv-payment-copy"><strong>Cash on Delivery (COD)</strong><small>Pay in cash when your order arrives</small></span>
                            <span class="pv-payment-indicator"></span>
                        </label>
                        <label class="pv-payment-option">
                            <input type="radio" name="payment_method" value="paypal">
                            <span class="pv-payment-icon"><i class="fa-brands fa-paypal" aria-hidden="true"></i></span>
                            <span class="pv-payment-copy"><strong>PayPal</strong><small>Sign in to your PayPal account to pay</small></span>
                            <span class="pv-payment-indicator"></span>
                        </label>
                    </div>

                    <div class="pv-payment-notice"
                         id="pvPaymentNotice"
                         hidden></div>

                    <p class="pv-checkout-secure">
                        <i class="fa-solid fa-lock"></i>
                        Secure payment. PureVia never stores your PIN or banking password.
                    </p>

                </section>

            </div>

            <!-- ORDER SUMMARY -->
            <aside class="pv-checkout-summary">

                <p class="pv-checkout-label">PAYMENT TOTAL</p>
                <h2>Order Summary</h2>

                <div class="pv-checkout-summary-count">
                    <span>Total items</span>
                    <strong><?= $totalQuantity ?></strong>
                </div>

                <div class="pv-checkout-summary-rows">
                    <div>
                        <span>Subtotal</span>
                        <strong><?= peso($subtotal) ?></strong>
                    </div>

                    <div>
                        <span>Shipping</span>
                        <strong><?= peso($shipping) ?></strong>
                    </div>
                </div>

                <div class="pv-checkout-summary-total">
                    <span>Total</span>
                    <strong><?= peso($total) ?></strong>
                </div>

                <button type="submit"
                        class="pv-place-order"
                        id="pvPlaceOrder"
                        <?= !$canCheckout ? 'disabled' : '' ?>>

                    <span id="pvPlaceOrderText">
                        Place order · <?= peso($total) ?>
                    </span>

                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <p class="pv-checkout-form-error"
                   id="pvCheckoutError"
                   role="alert"
                   hidden></p>

            </aside>

        </form>

    </div>

</main>

<?php include (PROJECT_ROOT . '/app/Controllers/partials/footer.php'); ?>

<script nonce="<?= pvScriptNonce() ?>">
window.PUREVIA_CHECKOUT = <?= pvJson([
    'baseUrl' => BASE_URL,
    'total' => $total,
    'canCheckout' => $canCheckout,
    'paypalConfigured' => PayPalClient::configured(),
    'paypalMode' => PayPalClient::mode(),
    'savedAddress' => $deliveryAddress ? array_intersect_key($deliveryAddress, array_flip([
        'recipient_first_name', 'recipient_last_name', 'phone', 'address_line1',
        'address_line2', 'province', 'city', 'barangay', 'postal_code', 'country'
    ])) : null
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>

<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/search.js?v=public-root-1"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/ph-address.js?v=<?= filemtime((PROJECT_ROOT . '/assets/js/ph-address.js')) ?>"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/checkout.js?v=<?= filemtime((PROJECT_ROOT . '/assets/js/checkout.js')) ?>"></script>

<script nonce="<?= pvScriptNonce() ?>" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
