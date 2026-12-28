<?php

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Services/PayPalClient.php');

function checkoutEsc(string|int|float|bool|null $value): string {
    return pvHtml((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function checkoutImage(?string $path): string {
    $fallback = BASE_URL . '/assets/images/products/default-product.svg';
    $path = trim((string) $path);

    if ($path === '') return $fallback;

    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string) parse_url($path, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true)
            ? $path : $fallback;
    }

    $filename = basename(str_replace('\\', '/', $path));

    return is_file((PROJECT_ROOT . '/uploads/products/') . $filename)
        ? BASE_URL . '/uploads/products/' . rawurlencode($filename)
        : $fallback;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$userId = (int) ($_SESSION['user_id'] ?? 0);

if ($userId <= 0) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Accept selection only from the Shopping Bag POST.
// A refresh uses the server-side saved selection.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals((string) $_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $posted = $_POST['selected_items'] ?? [];

    if (!is_array($posted)) {
        http_response_code(400);
        exit('Invalid cart selection.');
    }

    $ids = array_values(array_unique(array_filter(
        array_map('intval', $posted),
        static fn(int $id): bool => $id > 0
    )));

    if (!$ids || count($ids) > 100) {
        header('Location: ' . BASE_URL . '/cart.php');
        exit;
    }

    $_SESSION['checkout_selected_items'] = $ids;
    $_SESSION['checkout_token'] = bin2hex(random_bytes(32));

    header('Location: ' . BASE_URL . '/checkout.php', true, 303);
    exit;
}

$selectedIds = $_SESSION['checkout_selected_items'] ?? [];
if (empty($_SESSION['checkout_token'])) {
    $_SESSION['checkout_token'] = bin2hex(random_bytes(32));
}

if (!$selectedIds || !is_array($selectedIds)) {
    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

$items = [];
$customer = null;
$deliveryAddress = null;
$error = '';

try {
    $stmt = OrderQueries::prepareUsers($conn);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $customer = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$customer) {
        throw new RuntimeException('Customer account not found.');
    }

    $stmt = OrderQueries::prepareUserAddresses($conn);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $deliveryAddress = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $placeholders = implode(',', array_fill(
        0, count($selectedIds), '?'
    ));

    $types = 'i' . str_repeat('i', count($selectedIds));
    $params = array_merge([$userId], $selectedIds);

    $stmt = OrderQueries::prepareProductImages2($conn, $placeholders);

    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // All selected items must remain available.
    if (count($items) !== count($selectedIds)) {
        $error = 'Some selected products are unavailable or have insufficient stock. Return to your bag and review them.';
    }

} catch (Throwable $e) {
    error_log('Checkout loading error: ' . $e->getMessage());
    $error = 'Unable to load checkout details.';
}

$subtotal = 0.0;
$totalQuantity = 0;

foreach ($items as $item) {
    $subtotal += (float) $item['price'] * (int) $item['quantity'];
    $totalQuantity += (int) $item['quantity'];
}

$shipping = $items ? 8.00 : 0.00;
$total = $subtotal + $shipping;
$canCheckout = $error === '' && count($items) > 0;

$customerName = $deliveryAddress
    ? trim($deliveryAddress['recipient_first_name'] . ' ' . $deliveryAddress['recipient_last_name'])
    : trim((string) ($customer['name'] ?? ''));
$customerPhone = trim((string) ($deliveryAddress['phone'] ?? $customer['phone'] ?? ''));
$customerAddress = $deliveryAddress
    ? implode(', ', array_filter(array_map('trim', [
        $deliveryAddress['address_line1'],
        $deliveryAddress['address_line2'] ?? '',
        $deliveryAddress['barangay'] ?? '',
        $deliveryAddress['city'],
        $deliveryAddress['province'],
        $deliveryAddress['postal_code'],
        $deliveryAddress['country']
    ]), static fn(string $part): bool => $part !== ''))
    : '';
$hasAddress = $customerAddress !== '';

function peso(float $amount): string {
    return '₱' . number_format($amount, 2);
}
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/checkout.php';
