<?php

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

function cartEsc(?string $value): string
{
    return pvHtml($value ?? '', ENT_QUOTES, 'UTF-8');
}

function cartImage(?string $path): string
{
    $fallback = BASE_URL . '/assets/images/products/default-product.jpg';
    $path = trim((string) $path);

    if ($path === '') {
        return $fallback;
    }

    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string) parse_url($path, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true)
            ? $path : $fallback;
    }

    $filename = basename(str_replace('\\', '/', $path));

    if ($filename === '.' || $filename === '..') {
        return $fallback;
    }

    return is_file((PROJECT_ROOT . '/uploads/products/') . $filename)
        ? BASE_URL . '/uploads/products/' . rawurlencode($filename)
        : $fallback;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
$userId = (int) ($_SESSION['user_id'] ?? 0);
$items = [];
$variantsByProduct = [];
$error = '';

if ($userId > 0) {
    try {
        $stmt = OrderQueries::prepareProductImages($conn);

        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $productIds = array_values(array_unique(array_map(
            static fn(array $item): int => (int) $item['product_id'],
            $items
        )));

        if ($productIds) {
            $placeholders = implode(',', array_fill(
                0,
                count($productIds),
                '?'
            ));

            $types = str_repeat('i', count($productIds));

            $stmt = OrderQueries::prepareProductVariants($conn, $placeholders);

            $stmt->bind_param($types, ...$productIds);
            $stmt->execute();

            foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $variant) {
                $variantsByProduct[(int) $variant['product_id']][] = $variant;
            }

            $stmt->close();
        }
    } catch (Throwable $e) {
        error_log('Cart loading error: ' . $e->getMessage());
        $error = 'Unable to load your shopping bag.';
    }
}

$pageTitle = 'Shopping Bag | PureVia';
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/cart.php';
