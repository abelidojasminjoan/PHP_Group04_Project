<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function favoritesReply(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') favoritesReply(['success' => false, 'message' => 'Invalid request method.'], 405);
$input = $_GET['ids'] ?? '';
if (!is_string($input) || strlen($input) > 2200 || ($input !== '' && !preg_match('/^[1-9]\d*(,[1-9]\d*)*$/D', $input))) {
    favoritesReply(['success' => false, 'message' => 'Invalid product selection.'], 422);
}
$ids = $input === '' ? [] : array_values(array_unique(explode(',', $input)));
if (count($ids) > 100) favoritesReply(['success' => false, 'message' => 'Too many products requested.'], 422);
foreach ($ids as $id) {
    if (filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]) === false) {
        favoritesReply(['success' => false, 'message' => 'Invalid product selection.'], 422);
    }
}
if (!$ids) favoritesReply(['success' => true, 'products' => []]);

function favoriteImage(?string $path): string
{
    $fallback = BASE_URL . '/assets/images/products/default-product.svg';
    $path = trim((string) $path);
    if ($path === '') return $fallback;
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        return in_array(strtolower((string) parse_url($path, PHP_URL_SCHEME)), ['http', 'https'], true) ? $path : $fallback;
    }
    $filename = basename(str_replace('\\', '/', $path));
    return is_file((PROJECT_ROOT . '/uploads/products/') . $filename)
        ? BASE_URL . '/uploads/products/' . rawurlencode($filename) : $fallback;
}
try {
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = StorefrontQueries::prepareProductImages2($conn, $placeholders);
    $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt->execute();
    $products = [];
    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
        $products[] = [
            'id' => (int) $row['id'], 'name' => $row['product_name'], 'category' => $row['category_name'],
            'price' => (float) $row['price'], 'variantId' => (int) ($row['variant_id'] ?? 0),
            'stock' => (int) $row['stock_quantity'], 'image' => favoriteImage($row['image']),
            'reviewCount' => (int) $row['review_count'], 'rating' => (float) $row['rating']
        ];
    }
    $stmt->close();
    favoritesReply(['success' => true, 'products' => $products]);
} catch (Throwable $error) {
    error_log('PureVia favorites products: ' . $error->getMessage());
    favoritesReply(['success' => false, 'message' => 'Unable to load saved products. Please refresh and try again.'], 500);
}
