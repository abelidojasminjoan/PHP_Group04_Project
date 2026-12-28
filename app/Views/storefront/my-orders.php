<?php
// Template inputs supplied by the controller or parent component.
/** @var array<array-key, mixed> $orders */
/** @var mixed $nextDelivery */
/** @var array<array-key, mixed> $itemsByOrder */
/** @var array<array-key, mixed> $orderTabs */
/** @var array<array-key, mixed> $tabCounts */
/** @var array<array-key, mixed> $reviewForms */
/** @var mixed $returnRequests */
/** @var mixed $csrfToken */
/** @var array<array-key, mixed> $cancellations */
/** @var array<array-key, mixed> $returnForms */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | PureVia</title>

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
          href="<?= BASE_URL ?>/assets/css/my-orders.css">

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

<main class="mo-page">
    <div class="mo-container">
        <a href="<?= BASE_URL ?>/account/profile.php" class="mo-back">
            <?= moIcon('arrow-left') ?> Back to account
        </a>

        <div class="mo-heading">
            <div>
                <span class="mo-eyebrow">Your purchases</span>
                <h1>My orders</h1>
                <p>Keep an eye on deliveries, review past favorites, and manage every purchase.</p>
            </div>
            <div class="mo-total">
                <span class="mo-total-icon"><?= moIcon('box') ?></span>
                <div><strong><?= count($orders) ?></strong><span>Total orders</span></div>
            </div>
        </div>

        <section class="mo-delivery" aria-label="Next delivery">
            <div class="mo-delivery-content">
                <span class="mo-delivery-dot" aria-hidden="true"></span>
                <div>
                    <span class="mo-delivery-label">Next delivery</span>
                    <?php if ($nextDelivery): ?>
                        <?php
                        $deliveryPresentation = moPresentation($nextDelivery);
                        $deliveryItems = $itemsByOrder[(int) $nextDelivery['id']] ?? [];
                        $deliveryName = $deliveryItems ? moProductParts($deliveryItems[0])[0] : $nextDelivery['order_number'];
                        ?>
                        <h2><?= moEsc($deliveryPresentation['message']) ?></h2>
                        <p><?= moEsc($deliveryName) ?><?php if (count($deliveryItems) > 1): ?> &middot; +<?= count($deliveryItems) - 1 ?> more<?php endif; ?></p>
                    <?php else: ?>
                        <h2>No upcoming deliveries</h2>
                        <p>Your next delivery will appear here.</p>
                    <?php endif; ?>
                </div>
            </div>
            <a class="mo-delivery-button" href="<?= BASE_URL ?><?= $nextDelivery ? '/order-details.php?id=' . (int) $nextDelivery['id'] : '/shop.php' ?>">
                <?= $nextDelivery ? 'Track delivery' : 'Explore skincare' ?> <?= moIcon('chevron') ?>
            </a>
        </section>

        <section class="mo-orders-panel" aria-label="Your orders">
            <div class="mo-tabs" role="tablist" aria-label="Order status">
                <?php foreach ($orderTabs as $key => $label): ?>
                    <button type="button" class="mo-tab<?= $key === 'all' ? ' active' : '' ?>"
                            id="moTab-<?= moEsc($key) ?>" role="tab" data-tab="<?= moEsc($key) ?>"
                            aria-selected="<?= $key === 'all' ? 'true' : 'false' ?>"
                            tabindex="<?= $key === 'all' ? '0' : '-1' ?>" aria-controls="moOrderList">
                        <?= moEsc($label) ?><?php if ($tabCounts[$key] > 0): ?> <span class="mo-tab-count"><?= $tabCounts[$key] ?></span><?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="mo-panel-content">
                <div class="mo-search">
                    <span class="mo-search-icon"><?= moIcon('search') ?></span>
                    <input type="search" id="moSearch" placeholder="Search by order ID or product"
                           autocomplete="off" aria-label="Search your orders">
                </div>

                <div class="mo-order-list" id="moOrderList" role="tabpanel" aria-labelledby="moTab-all" tabindex="0">
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $orderId = (int) $order['id'];
                        $items = $itemsByOrder[$orderId] ?? [];
                        $tab = moTab($order);
                        $presentation = moPresentation($order);
                        $canCancel = canCancelCustomerOrder($order);
                        $detailsUrl = BASE_URL . '/order-details.php?id=' . $orderId;
                        $productNames = implode(' ', array_column($items, 'product_name'));
                        $firstProductId = 0;
                        foreach ($items as $item) {
                            if ((int) $item['product_id'] > 0) {
                                $firstProductId = (int) $item['product_id'];
                                break;
                            }
                        }
                        $buyAgainUrl = $firstProductId ? BASE_URL . '/product.php?id=' . $firstProductId : BASE_URL . '/shop.php';
                        $supportUrl = 'mailto:purevia@gmail.com?subject=' . rawurlencode('Order ' . $order['order_number']);
                        ?>
                        <article class="mo-order-card mo-card-<?= moEsc($tab) ?>"
                                 data-tab="<?= moEsc($tab) ?>" data-search="<?= moEsc(mb_strtolower($order['order_number'] . ' ' . $productNames)) ?>">
                            <div class="mo-order-header">
                                <div class="mo-order-identity">
                                    <span class="mo-field-label">Order number</span>
                                    <strong class="mo-order-number"><?= moEsc($order['order_number']) ?></strong>
                                </div>
                                <div class="mo-order-date">
                                    <span class="mo-field-label">Placed on</span>
                                    <time datetime="<?= moEsc(date('Y-m-d', strtotime($order['created_at']))) ?>"><?= moEsc(date('F j, Y', strtotime($order['created_at']))) ?></time>
                                </div>
                                <span class="mo-status mo-status-<?= moEsc($tab) ?>"><?= moIcon($presentation['icon']) ?> <?= moEsc($presentation['label']) ?></span>
                            </div>
                            <div class="mo-order-body">
                                <div class="mo-order-items">
                                    <?php foreach ($items as $item): ?>
                                        <?php [$productName, $productMeta] = moProductParts($item); ?>
                                        <div class="mo-product">
                                            <div class="mo-product-image">
                                                <img src="<?= moEsc(moImage($item['gallery_image'] ?: $item['image'])) ?>"
                                                     alt="<?= moEsc($productName) ?>" loading="lazy" width="100" height="100"
                                                     data-image-fallback="<?= moEsc(BASE_URL) ?>/assets/images/products/default-product.svg">
                                            </div>
                                            <div class="mo-product-info">
                                                <span class="mo-product-state"><?= moEsc($presentation['state']) ?></span>
                                                <?php if ((int) $item['product_id'] > 0): ?>
                                                    <a href="<?= BASE_URL ?>/product.php?id=<?= (int) $item['product_id'] ?>" class="mo-product-name"><?= moEsc($productName) ?></a>
                                                <?php else: ?>
                                                    <strong class="mo-product-name"><?= moEsc($productName) ?></strong>
                                                <?php endif; ?>
                                                <span class="mo-product-meta"><?= moEsc($productMeta) ?></span>
                                                <span class="mo-product-quantity">Qty <?= (int) $item['quantity'] ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (!$items): ?><p class="mo-product-meta">Product details are available in your order.</p><?php endif; ?>
                                </div>
                                <div class="mo-order-update">
                                    <?php if ($presentation['message'] !== ''): ?><span><?= moEsc($presentation['message']) ?></span><?php endif; ?>
                                    <?php if ($tab === 'receive'): ?>
                                        <div class="mo-delivery-progress" role="img" aria-label="In transit: delivery is on its way">
                                            <?php for ($step = 1; $step <= 4; $step++): ?><span class="<?= $step <= $presentation['progress'] ? 'is-complete' : '' ?>"></span><?php endfor; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mo-order-total"><span>Total</span><strong><?= moMoney($order['total_amount']) ?></strong></div>
                            </div>
                            <div class="mo-order-footer">
                                <a href="<?= moEsc($detailsUrl) ?>" class="mo-details-link">View order details <?= moIcon('chevron') ?></a>
                                <div class="mo-order-actions<?= $tab === 'pending' ? ' mo-pending-actions' : '' ?>">
                                    <?php if ($tab === 'pending'): ?>
                                        <a href="<?= moEsc($supportUrl) ?>" class="mo-button mo-button-outline">Contact support</a>
                                        <div class="mo-cancellation-control">
                                            <button type="button" class="mo-button mo-button-primary mo-cancel-order"
                                                    data-cancel-id="<?= $orderId ?>" data-order-number="<?= moEsc($order['order_number']) ?>"
                                                    aria-describedby="moCancellationNotice-<?= $orderId ?>" <?= $canCancel ? '' : 'disabled' ?>>Cancel order</button>
                                            <p class="mo-cancellation-deadline" id="moCancellationNotice-<?= $orderId ?>"><?= moEsc(orderCancellationNotice($order)) ?></p>
                                        </div>
                                    <?php else: ?>
                                        <?php if ($tab === 'cancelled'): ?><button type="button" class="mo-button mo-button-outline" data-cancellation-details="<?= $orderId ?>">Cancellation details</button><?php endif; ?>
                                        <?php if ($tab === 'ship'): ?><a href="<?= moEsc($supportUrl) ?>" class="mo-button mo-button-outline">Contact support</a><?php endif; ?>
                                        <?php if ($tab === 'completed'): ?>
                                            <?php if ($firstProductId): ?><button type="button" class="mo-button mo-button-outline" data-review-order="<?= $orderId ?>" <?= empty($reviewForms[$orderId]['items']) ? 'disabled' : '' ?>><?= empty($reviewForms[$orderId]['items']) ? 'Review submitted' : 'Write a review' ?></button><?php endif; ?>
                                            <button type="button" class="mo-button mo-button-outline" data-return-id="<?= $orderId ?>" <?= isset($returnRequests[$orderId]) || !$items ? 'disabled' : '' ?>><?= isset($returnRequests[$orderId]) ? 'Return requested' : 'Return item' ?></button>
                                        <?php endif; ?>
                                        <?php if ($tab === 'returned'): ?><a href="<?= moEsc($detailsUrl) ?>" class="mo-button mo-button-outline">Return details</a><?php endif; ?>
                                        <a href="<?= moEsc($buyAgainUrl) ?>" class="mo-button mo-button-primary">Buy again</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="mo-empty" id="moEmpty" <?= $orders ? 'hidden' : '' ?>>
                    <span class="mo-empty-icon"><?= moIcon('bag') ?></span>
                    <h2><?= $orders ? 'No matching orders' : 'Your orders start here' ?></h2>
                    <p><?= $orders ? 'Try another status or search term.' : 'Your purchases will appear here once you place an order.' ?></p>
                    <a href="<?= BASE_URL ?>/shop.php" class="mo-button mo-button-outline">Explore skincare</a>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include (PROJECT_ROOT . '/app/Controllers/partials/order_cancellation_modals.php'); ?>
<?php include (PROJECT_ROOT . '/app/Controllers/partials/order_return_modal.php'); ?>
<?php include (PROJECT_ROOT . '/app/Controllers/partials/product-review-dialog.php'); ?>
<script nonce="<?= pvScriptNonce() ?>">window.PUREVIA_PRODUCT_REVIEWS = { orders: <?= pvJson($reviewForms) ?> };</script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/product-review.js"></script>

<script nonce="<?= pvScriptNonce() ?>">
    window.PUREVIA_ORDERS = {
        baseUrl: <?= pvJson(BASE_URL) ?>,
        csrfToken: <?= pvJson($csrfToken) ?>,
        cancellations: <?= pvJson($cancellations, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        returns: <?= pvJson($returnForms, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    };
</script>

<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/search.js?v=public-root-1"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/order-cancellation.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/order-returns.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/my-orders.js"></script>
<script nonce="<?= pvScriptNonce() ?>" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
