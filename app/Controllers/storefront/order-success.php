<?php

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$userId = (int) ($_SESSION['user_id'] ?? 0);
$orderId = (int) ($_SESSION['confirmed_order_id'] ?? 0);
$paypalOrder = null;
$paypalAutoAction = '';
$paypalNotice = '';
$paypalReturnId = filter_var($_GET['paypal_order_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($userId > 0 && $paypalReturnId) {
    require_once (PROJECT_ROOT . '/app/Models/PayPalCheckout.php');
    require_once (PROJECT_ROOT . '/app/Services/PayPalReturn.php');
    try {
        // The query string selects only an order owned by the signed-in customer.
        $paypalOrder = PayPalCheckout::find($conn, $userId, $paypalReturnId);
        $orderId = $paypalReturnId;
        try {
            $paypalAutoAction = pureViaPayPalReturnAction($_GET, $paypalOrder);
        } catch (DomainException $error) {
            $paypalNotice = $error->getMessage();
        }
        if (isset($_GET['cancelled']) && $paypalOrder['state'] === 'pending') {
            $paypalNotice = 'PayPal payment was not completed. Your order is saved with payment pending.';
        }
    } catch (Throwable $error) {
        error_log('PureVia PayPal return: ' . $error->getMessage());
        header('Location: ' . BASE_URL . '/my-orders.php');
        exit;
    }
}
$pendingPayPal = $paypalOrder !== null && $paypalOrder['state'] === 'pending' && $paypalOrder['order_status'] === 'pending';
if ($pendingPayPal && empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

if ($userId <= 0 || $orderId <= 0) {
    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

$stmt = StorefrontQueries::prepareOrders($conn);

$stmt->bind_param('ii', $orderId, $userId);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

function orderEsc(mixed $value): string
{
    return pvHtml(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/order-success.php';
