<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Models/order-cancellation.php');
require_once (PROJECT_ROOT . '/app/Models/order-returns.php');

$userId = (int) ($_SESSION['user_id'] ?? 0);

if ($userId <= 0) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$orderId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$orderId) {
    header('Location: ' . BASE_URL . '/my-orders.php');
    exit;
}

function odEsc(mixed $value): string
{
    return pvHtml(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function odMoney(mixed $value): string
{
    return '₱' . number_format((float) $value, 2);
}

function odImage(?string $path): string
{
    $fallback = BASE_URL . '/assets/images/products/default-product.svg';
    $path = trim((string) $path);

    if ($path === '') {
        return $fallback;
    }

    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string) parse_url($path, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true)
            ? $path
            : $fallback;
    }

    $filename = basename(str_replace('\\', '/', $path));

    if (
        $filename === '' ||
        $filename === '.' ||
        $filename === '..' ||
        !is_file((PROJECT_ROOT . '/uploads/products/') . $filename)
    ) {
        return $fallback;
    }

    return BASE_URL . '/uploads/products/' . rawurlencode($filename);
}

function odIcon(string $name): string
{
    $paths = [
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'box' => '<path d="m12 3 9 4.5v9L12 21l-9-4.5v-9L12 3Z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9M7.5 5.25l9 4.5"/>',
        'truck' => '<path d="M3 5h11v12H3zM14 9h4l3 4v4h-7M14 13h7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'bag' => '<path d="M6 7h12l1 14H5L6 7Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/>',
        'pin' => '<path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'spark' => '<path d="M12 3c1.1 5.6 3.4 7.9 9 9-5.6 1.1-7.9 3.4-9 9-1.1-5.6-3.4-7.9-9-9 5.6-1.1 7.9-3.4 9-9Z"/>',
        'arrow-left' => '<path d="m12 5-7 7 7 7M5 12h15"/>',
        'chevron' => '<path d="m9 5 7 7-7 7"/>',
        'close' => '<path d="m6 6 12 12M6 18 18 6"/>',
    ];
    return '<svg class="od-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . ($paths[$name] ?? $paths['box']) . '</svg>';
}

function odProductParts(array $item): array
{
    $name = (string) $item['product_name'];
    if (preg_match('/^(.+?)\s+\(([^()]*)\)$/u', $name, $parts)) {
        return [$parts[1], $parts[2]];
    }
    return [$name, ''];
}

$stmt = StorefrontQueries::preparePayments($conn);

$stmt->bind_param('ii', $orderId, $userId);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    http_response_code(404);
    exit('Order not found.');
}

$itemStmt = StorefrontQueries::prepareProductImages($conn);

$itemStmt->bind_param('i', $orderId);
$itemStmt->execute();

$items = $itemStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$itemStmt->close();

$returnRequests = orderReturnEligible($order) ? customerReturnRequests($conn, $userId) : [];
$returnForm = orderReturnEligible($order) && !isset($returnRequests[(int) $orderId])
    ? [(int) $orderId => orderReturnFormData($order, $items, 'odImage')] : [];

$status = strtolower((string) $order['order_status']);
$paymentStatus = strtolower((string) $order['payment_status']);
$paymentMethod = strtolower((string) ($order['payment_method'] ?? 'cod'));

$statusLabels = [
    'pending' => 'Pending',
    'confirmed' => 'To ship',
    'preparing' => 'To ship',
    'shipping' => 'To receive',
    'delivered' => 'Completed',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled'
];

$statusLabel = $statusLabels[$status] ?? ucfirst($status);

$paymentLabels = [
    'cod' => 'Cash on Delivery',
    'card' => 'Credit or Debit Card',
    'online' => 'PayPal'
];

$paymentLabel = $paymentLabels[$paymentMethod]
    ?? ucfirst($paymentMethod);

$steps = [
    ['label' => $status === 'pending' ? 'Order placed' : 'Order confirmed', 'description' => $status === 'pending' ? 'Awaiting confirmation' : 'We received your order', 'icon' => 'check'],
    ['label' => 'Preparing', 'description' => 'Packed with care', 'icon' => 'box'],
    ['label' => 'On the way', 'description' => 'With our delivery partner', 'icon' => 'truck'],
    ['label' => 'Delivered', 'description' => 'Enjoy your skincare', 'icon' => 'bag'],
];

[$progressTitle, $progressHint] = match ($status) {
    'pending' => ['Your order is awaiting confirmation', 'Confirming shortly'],
    'confirmed', 'preparing' => ['Your order is being prepared', 'Being prepared'],
    'shipping' => ['Your parcel is on its way', 'With our delivery partner'],
    'delivered', 'completed' => ['Your order has been delivered', 'Delivery complete'],
    'cancelled' => ['This order has been cancelled', 'Cancelled'],
    default => ['Your order updates', $statusLabel],
};
$statusIcon = match ($status) {
    'shipping' => 'truck', 'delivered', 'completed' => 'bag', default => 'box',
};

$stepIndex = match ($status) {
    'pending' => 0,
    'confirmed', 'preparing' => 1,
    'shipping' => 2,
    'delivered', 'completed' => 3,
    default => -1
};

$canCancel = canCancelCustomerOrder($order);

$recipient = trim(
    (string) ($order['first_name'] ?? '') . ' ' .
    (string) ($order['last_name'] ?? '')
);

$addressParts = array_filter([
    $order['address_line1'] ?? '',
    $order['address_line2'] ?? '',
    $order['barangay'] ?? '',
    $order['city'] ?? '',
    $order['province'] ?? '',
    $order['postal_code'] ?? ''
], static fn($value) => trim((string) $value) !== '');

$fullAddress = implode(', ', $addressParts);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/order-details.php';
