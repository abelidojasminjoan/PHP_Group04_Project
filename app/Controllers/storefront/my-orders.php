<?php

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Models/order-cancellation.php');
require_once (PROJECT_ROOT . '/app/Models/order-returns.php');

$userId = (int) ($_SESSION['user_id'] ?? 0);

if ($userId <= 0) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

function moEsc(mixed $value): string
{
    return pvHtml(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function moMoney(mixed $value): string
{
    return '₱' . number_format((float) $value, 2);
}

function moImage(?string $path): string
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

    if ($filename === '' || $filename === '.' || $filename === '..') {
        return $fallback;
    }

    if (!is_file((PROJECT_ROOT . '/uploads/products/') . $filename)) {
        return $fallback;
    }

    return BASE_URL . '/uploads/products/' . rawurlencode($filename);
}

function moTab(array $order): string
{
    return match ((string) $order['order_status']) {
        'cancelled' => 'cancelled',
        'returned' => 'returned',
        'delivered', 'completed' => 'completed',
        'shipping' => 'receive',
        'confirmed', 'preparing' => 'ship',
        default => 'pending'
    };
}

function moPresentation(array $order): array
{
    return match (moTab($order)) {
        'ship' => ['label' => 'To ship', 'state' => 'Being prepared', 'message' => 'Getting ready to ship', 'icon' => 'box', 'progress' => 2],
        'receive' => ['label' => 'To receive', 'state' => 'In transit', 'message' => 'On its way to you', 'icon' => 'truck', 'progress' => 3],
        'completed' => ['label' => 'Completed', 'state' => 'Delivered', 'message' => 'Delivery complete', 'icon' => 'bag', 'progress' => 4],
        'cancelled' => ['label' => 'Cancelled', 'state' => 'Order cancelled', 'message' => '', 'icon' => 'box', 'progress' => 0],
        'returned' => ['label' => 'Returned', 'state' => 'Return completed', 'message' => '', 'icon' => 'bag', 'progress' => 0],
        default => ['label' => 'Pending', 'state' => 'Awaiting confirmation', 'message' => $order['payment_status'] === 'failed' ? 'Please review your payment' : 'Confirming shortly', 'icon' => 'box', 'progress' => 1],
    };
}

function moIcon(string $name): string
{
    $paths = [
        'box' => '<path d="m12 3 9 4.5v9L12 21l-9-4.5v-9L12 3Z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9M7.5 5.25l9 4.5"/>',
        'truck' => '<path d="M3 5h11v12H3zM14 9h4l3 4v4h-7M14 13h7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'bag' => '<path d="M6 7h12l1 14H5L6 7Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/>',
        'arrow-left' => '<path d="m12 5-7 7 7 7M5 12h15"/>',
        'chevron' => '<path d="m9 5 7 7-7 7"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . ($paths[$name] ?? $paths['box']) . '</svg>';
}

function moProductParts(array $item): array
{
    $name = (string) $item['product_name'];
    if (preg_match('/^(.+?)\s+\(([^()]*)\)$/u', $name, $parts)) {
        return [$parts[1], $parts[2]];
    }
    return [$name, moMoney($item['unit_price']) . ' each'];
}

// GET CUSTOMER ORDERS

$stmt = OrderQueries::preparePayments($conn);

$stmt->bind_param('i', $userId);
$stmt->execute();

$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// GET ORDER ITEMS

$orderIds = array_map(
    static fn(array $order): int => (int) $order['id'],
    $orders
);

$itemsByOrder = [];

if ($orderIds) {
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $types = str_repeat('i', count($orderIds));

    $itemStmt = OrderQueries::prepareProductImages3($conn, $placeholders);

    $itemStmt->bind_param($types, ...$orderIds);
    $itemStmt->execute();

    foreach ($itemStmt->get_result()->fetch_all(MYSQLI_ASSOC) as $item) {
        $itemsByOrder[(int) $item['order_id']][] = $item;
    }

    $itemStmt->close();
}

$orderTabs = [
    'all' => 'All', 'pending' => 'Pending', 'ship' => 'To ship',
    'receive' => 'To receive', 'completed' => 'Completed',
    'cancelled' => 'Cancelled', 'returned' => 'Returned',
];
$tabCounts = array_fill_keys(array_keys($orderTabs), 0);
$tabCounts['all'] = count($orders);
$nextDelivery = null;
$deliveryPriority = 0;
$cancellations = [];
$returnForms = [];
$returnRequests = $orders ? customerReturnRequests($conn, $userId) : [];
foreach ($orders as $order) {
    $orderTab = moTab($order);
    $tabCounts[$orderTab]++;
    if ($orderTab === 'cancelled') {
        $cancellations[(int) $order['id']] = orderCancellationDetails($order);
    }
    if (orderReturnEligible($order) && !isset($returnRequests[(int) $order['id']])) {
        $returnForms[(int) $order['id']] = orderReturnFormData($order, $itemsByOrder[(int) $order['id']] ?? [], 'moImage');
    }
    $priority = ['pending' => 1, 'ship' => 2, 'receive' => 3][$orderTab] ?? 0;
    if ($priority > $deliveryPriority) {
        $deliveryPriority = $priority;
        $nextDelivery = $order;
    }
}

// Reviews are available for delivered purchases, once per product per customer.
$reviewForms = [];
$reviewStmt = OrderQueries::prepareProductReviews($conn);
$reviewStmt->bind_param('i', $userId);
$reviewStmt->execute();
$reviewedProducts = array_fill_keys(array_column($reviewStmt->get_result()->fetch_all(MYSQLI_ASSOC), 'product_id'), true);
$reviewStmt->close();
foreach ($orders as $reviewOrder) {
    if (moTab($reviewOrder) !== 'completed') continue;
    $reviewItems = [];
    foreach ($itemsByOrder[(int) $reviewOrder['id']] ?? [] as $reviewItem) {
        $pid = (int) $reviewItem['product_id'];
        if ($pid < 1 || isset($reviewedProducts[$pid])) continue;
        [$name, $variant] = moProductParts($reviewItem);
        if (isset($reviewItems[$pid])) {
            $reviewItems[$pid]['quantity'] += (int) $reviewItem['quantity'];
            if (!str_contains($reviewItems[$pid]['variant'], $variant)) $reviewItems[$pid]['variant'] .= ' · ' . $variant;
            continue;
        }
        $reviewItems[$pid] = ['id' => $pid, 'name' => $name, 'variant' => $variant, 'quantity' => (int) $reviewItem['quantity']];
    }
    $reviewForms[(int) $reviewOrder['id']] = ['items' => array_values($reviewItems)];
}
// CSRF TOKEN

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/my-orders.php';
