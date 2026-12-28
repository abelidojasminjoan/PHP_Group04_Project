<?php
// Template inputs supplied by the controller or parent component.
/** @var mixed $row */
/** @var mixed $message */
/** @var mixed $autoAction */
/** @var int $orderId */
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>PayPal payment | PureVia</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/order-success.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/paypal.css"></head><body>
<main class="pv-success-page"><div class="pv-success-content">
<h1><?= $row && $row['state'] === 'paid' ? 'Payment received' : 'Your PayPal payment' ?></h1>
<p id="pvPayPalError" role="alert" <?= $message === '' ? 'hidden' : '' ?>><?= pvHtml($message) ?></p>
<?php if ($row): ?>
<p><?= pvHtml($row['order_number']) ?> · PHP <?= pvHtml($row['total_amount']) ?></p>
<?php if ($row['state'] === 'pending'): ?>
<p id="pvPayPalStatus" role="status" aria-live="polite"><?= isset($_GET['cancelled']) ? 'PayPal checkout was closed. You can continue payment or cancel this order.' : ($autoAction === 'confirm' ? 'Verifying your PayPal payment…' : ($autoAction === 'start' ? 'Connecting to PayPal…' : 'Continue to PayPal to approve payment, or check an existing payment.')) ?></p>
<p>Your items are reserved while this order awaits payment.</p>
<form method="post" action="<?= BASE_URL ?>/paypal-payment.php?order_id=<?= (int) $orderId ?>" class="pv-paypal-actions" id="pvPayPalPaymentForm" data-auto-action="<?= pvHtml($autoAction) ?>" data-paypal-host="<?= PayPalClient::mode() === 'live' ? 'www.paypal.com' : 'www.sandbox.paypal.com' ?>">
<input type="hidden" name="csrf_token" value="<?= pvHtml($_SESSION['csrf_token']) ?>">
<button class="pv-success-button pv-success-primary" name="action" value="start">Continue to PayPal</button>
<button class="pv-success-button pv-success-primary" name="action" value="confirm">Check payment</button>
<button class="pv-success-button pv-success-secondary" name="action" value="cancel">Cancel unpaid order</button>
</form>
<?php else: ?><p><?= $row['state'] === 'paid' ? 'Your payment has been verified.' : 'This order was cancelled. No payment is recorded.' ?></p><?php endif; ?>
<?php endif; ?>
<p><a href="<?= BASE_URL ?>/my-orders.php">My orders</a> · <a href="<?= BASE_URL ?>/cart.php">Shopping bag</a></p>
</div></main><script nonce="<?= pvScriptNonce() ?>" src="<?= BASE_URL ?>/assets/js/paypal-payment.js?v=<?= filemtime((PROJECT_ROOT . '/assets/js/paypal-payment.js')) ?>"></script></body></html>