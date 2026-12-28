<?php
// Template inputs supplied by the controller or parent component.
/** @var array<string, mixed>|null $order */
/** @var mixed $orderId */
/** @var string $status */
/** @var mixed $statusIcon */
/** @var mixed $statusLabel */
/** @var mixed $progressTitle */
/** @var mixed $progressHint */
/** @var array<array-key, mixed> $steps */
/** @var mixed $stepIndex */
/** @var array<array-key, mixed> $items */
/** @var mixed $paymentLabel */
/** @var string $paymentMethod */
/** @var string $paymentStatus */
/** @var string $recipient */
/** @var mixed $fullAddress */
/** @var mixed $canCancel */
/** @var mixed $returnRequests */
/** @var mixed $returnForm */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= odEsc($order['order_number']) ?> | PureVia
    </title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/header.css">

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/search.css">

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/order-details.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Poppins:wght@300;400;500;600&family=Source+Serif+4:wght@500&display=swap" rel="stylesheet">
    <!-- Responsive adjustments -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/responsive.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/order-cancellation.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/form2.css">
</head>

<body>

<?php include (PROJECT_ROOT . '/app/Controllers/partials/header.php'); ?>
<?php if (($order['payment_method'] ?? '') === 'online' && $order['payment_status'] === 'pending' && $order['order_status'] === 'pending'): ?>
<p class="od-payment-resume"><a href="<?= BASE_URL ?>/paypal-payment.php?order_id=<?= (int)$orderId ?>">Continue or cancel PayPal payment</a></p>
<?php endif; ?>

<main class="od-page">
    <div class="od-container">
        <a href="<?= BASE_URL ?>/my-orders.php" class="od-back">
            <?= odIcon('arrow-left') ?> Back to my orders
        </a>

        <div class="od-heading">
            <div>
                <span class="od-eyebrow">Order <?= odEsc($order['order_number']) ?></span>
                <h1>Order details</h1>
                <p>Placed on <time datetime="<?= odEsc(date('Y-m-d', strtotime($order['created_at']))) ?>"><?= odEsc(date('F j, Y', strtotime($order['created_at']))) ?></time></p>
            </div>
            <span class="od-status od-status-<?= odEsc($status) ?>"><?= odIcon($statusIcon) ?> <?= odEsc($statusLabel) ?></span>
        </div>

        <section class="od-progress-card" aria-label="Order progress">
            <div class="od-progress-header">
                <div>
                    <span class="od-progress-eyebrow">Order progress</span>
                    <h2><?= odEsc($progressTitle) ?></h2>
                </div>
                <span class="od-progress-hint"><?= odEsc($progressHint) ?></span>
            </div>
            <?php if ($status === 'cancelled'): ?>
                <div class="od-cancelled-progress" id="cancellation-details"><?= odIcon('close') ?> This order has been cancelled.</div>
            <?php else: ?>
                <div class="od-progress" role="list">
                    <?php foreach ($steps as $index => $step): ?>
                        <div class="od-step<?= $index < $stepIndex ? ' is-complete' : '' ?><?= $index === $stepIndex ? ' is-current' : '' ?>"
                             role="listitem" <?= $index === $stepIndex ? 'aria-current="step"' : '' ?>>
                            <span class="od-step-circle"><?= odIcon($step['icon']) ?></span>
                            <span class="od-step-label"><?= odEsc($step['label']) ?></span>
                            <span class="od-step-description"><?= odEsc($step['description']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <div class="od-grid">
            <div class="od-selection">
                <section class="od-card od-items-card">
                    <div class="od-items-heading">
                        <div><span class="od-eyebrow">Your selection</span><h2>Items ordered</h2></div>
                        <span class="od-item-count"><?= count($items) ?> <?= count($items) === 1 ? 'item' : 'items' ?></span>
                    </div>
                    <div class="od-items">
                        <?php foreach ($items as $item): ?>
                            <?php [$productName, $productMeta] = odProductParts($item); ?>
                            <div class="od-item">
                                <div class="od-item-image">
                                    <img src="<?= odEsc(odImage($item['gallery_image'] ?: $item['image'])) ?>"
                                         alt="<?= odEsc($productName) ?>" loading="lazy" width="158" height="168"
                                         data-image-fallback="<?= odEsc(BASE_URL) ?>/assets/images/products/default-product.svg">
                                    <span class="od-image-brand">PureVia</span>
                                </div>
                                <div class="od-item-info">
                                    <span class="od-item-category">Daily skin essential</span>
                                    <h3><?= odEsc($productName) ?></h3>
                                    <?php if ($productMeta !== ''): ?><p class="od-item-meta"><?= odEsc($productMeta) ?></p><?php endif; ?>
                                    <div class="od-item-facts">
                                        <span>Quantity <strong><?= (int) $item['quantity'] ?></strong></span>
                                        <span>Price <strong><?= odMoney($item['unit_price']) ?></strong></span>
                                    </div>
                                </div>
                                <strong class="od-item-price"><?= odMoney($item['subtotal']) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <aside class="od-packing-note">
                    <span class="od-note-icon"><?= odIcon('spark') ?></span>
                    <div>
                        <span class="od-note-eyebrow">A note from PureVia</span>
                        <h2>Skincare, thoughtfully packed</h2>
                        <p>Every order is checked by hand and packed to keep your products safe on their way to you.</p>
                    </div>
                </aside>
            </div>

            <div class="od-sidebar">
                <section class="od-card od-payment-card">
                    <div class="od-card-heading">
                        <span class="od-card-icon"><?= odIcon('bag') ?></span>
                        <div><span class="od-eyebrow">Payment</span><h2>Order summary</h2></div>
                    </div>
                    <div class="od-summary-row"><span>Subtotal</span><strong><?= odMoney($order['subtotal']) ?></strong></div>
                    <div class="od-summary-row">
                        <span>Shipping</span>
                        <?php if ((float) $order['shipping_fee'] === 0.0): ?><strong class="od-complimentary">Complimentary</strong>
                        <?php else: ?><strong><?= odMoney($order['shipping_fee']) ?></strong><?php endif; ?>
                    </div>
                    <div class="od-summary-row od-summary-total"><span>Total</span><strong><?= odMoney($order['total_amount']) ?></strong></div>
                    <p class="od-payment-note"><span class="od-payment-dot" aria-hidden="true"></span><?= odEsc($paymentLabel) ?><?php if ($paymentMethod !== 'cod'): ?><span class="od-payment-<?= odEsc($paymentStatus) ?>"> &middot; <?= odEsc(ucfirst($paymentStatus)) ?></span><?php endif; ?></p>
                </section>

                <section class="od-card od-address-card">
                    <div class="od-card-heading">
                        <span class="od-card-icon"><?= odIcon('pin') ?></span>
                        <div><span class="od-eyebrow">Shipping to</span><h2>Delivery address</h2></div>
                    </div>
                    <?php if ($recipient !== ''): ?><strong class="od-recipient"><?= odEsc($recipient) ?></strong><?php endif; ?>
                    <?php if (!empty($order['phone'])): ?><p class="od-address-phone"><?= odEsc($order['phone']) ?></p><?php endif; ?>
                    <p class="od-address-text"><?= odEsc($fullAddress ?: 'Address not available') ?></p>
                </section>

                <?php if ($status === 'pending'): ?>
                    <div class="od-cancellation-actions">
                        <a class="od-contact-support" href="<?= odEsc('mailto:purevia@gmail.com?subject=' . rawurlencode('Order ' . $order['order_number'])) ?>">Contact support <?= odIcon('chevron') ?></a>
                        <button type="button" class="od-cancel-order" id="odCancelOrder" data-cancel-id="<?= (int) $orderId ?>" data-order-number="<?= odEsc($order['order_number']) ?>" aria-describedby="odCancellationNotice" <?= $canCancel ? '' : 'disabled' ?>>Cancel order</button>
                        <p class="od-cancellation-deadline" id="odCancellationNotice"><?= odEsc(orderCancellationNotice($order)) ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($status === 'cancelled'): ?>
                    <button type="button" class="od-contact-support" data-cancellation-details="<?= (int) $orderId ?>">Cancellation details <?= odIcon('chevron') ?></button>
                <?php endif; ?>
                <?php if (orderReturnEligible($order)): ?>
                    <button type="button" class="od-contact-support" data-return-id="<?= (int) $orderId ?>" <?= isset($returnRequests[(int) $orderId]) || !$items ? 'disabled' : '' ?>><?= isset($returnRequests[(int) $orderId]) ? 'Return requested' : 'Return item' ?></button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include (PROJECT_ROOT . '/app/Controllers/partials/order_cancellation_modals.php'); ?>
<?php include (PROJECT_ROOT . '/app/Controllers/partials/order_return_modal.php'); ?>

<script nonce="<?= pvScriptNonce() ?>">
window.PUREVIA_ORDER_DETAILS = <?= pvJson([
    'baseUrl' => BASE_URL,
    'orderId' => (int) $orderId,
    'csrfToken' => $_SESSION['csrf_token'],
    'cancellations' => $status === 'cancelled' ? [(int) $orderId => orderCancellationDetails($order)] : [],
    'returns' => $returnForm
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>

<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/search.js?v=public-root-1"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/order-cancellation.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/order-returns.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/order-details.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
