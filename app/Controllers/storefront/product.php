<?php
require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

function pdEsc(?string $value): string
{
    return pvHtml($value ?? '', ENT_QUOTES, 'UTF-8');
}

function pdImage(?string $path): string
{
    $fallback = BASE_URL . '/assets/images/products/default-product.jpg';
    $path = trim((string) $path);

    if ($path === '') {
        return $fallback;
    }

    if (filter_var($path, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string) parse_url($path, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $path : $fallback;
    }

    $filename = basename(str_replace('\\', '/', $path));

    if ($filename === '.' || $filename === '..') {
        return $fallback;
    }

    // Use a square background-extended copy in the detail gallery when available.
    $squarePath = '/uploads/products/gallery-square/' . $filename;
    if (is_file(PROJECT_ROOT . $squarePath)) {
        return BASE_URL . '/uploads/products/gallery-square/' . rawurlencode($filename);
    }
    return is_file((PROJECT_ROOT . '/uploads/products/') . $filename)
        ? BASE_URL . '/uploads/products/' . rawurlencode($filename)
        : $fallback;
}

function pdRows(mysqli $conn, string $sql, int $productId): array
{
    $stmt = StorefrontQueries::prepareStatement($conn, $sql);
    $stmt->bind_param('i', $productId);
    $stmt->execute();

    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$productId || $productId < 1) {
    http_response_code(404);
    exit('Product not found.');
}

/* PRODUCT */

$rows = pdRows($conn, "
    SELECT
        p.id,
        p.product_name,
        p.product_code,
        p.description,
        COALESCE(NULLIF(TRIM(ps.routine_instructions), ''), p.usage_instructions) AS usage_instructions,
        p.price,
        p.image,
        p.stock_quantity,
        COALESCE(ps.ingredients_complete, 0) AS ingredients_complete,
        c.category_name
    FROM products p
    INNER JOIN categories c ON c.id = p.category_id
    LEFT JOIN product_suitability ps ON ps.product_id = p.id
    WHERE p.id = ?
      AND p.status = 'active'
      AND c.status = 'active'
    LIMIT 1
", $productId);

$product = $rows[0] ?? null;

if (!$product) {
    http_response_code(404);
    exit('This product is unavailable.');
}

$pageTitle = $product['product_name'] . ' | PureVia';

/* PRODUCT IMAGES */

$imageRows = pdRows($conn, "
    SELECT image_path
    FROM product_images
    WHERE product_id = ?
    ORDER BY sort_order ASC, id ASC
", $productId);

$images = [];

foreach ($imageRows as $row) {
    if (trim((string) $row['image_path']) !== '') {
        $images[] = pdImage($row['image_path']);
    }
}

if (!$images) {
    $images[] = pdImage($product['image']);
}

$images = array_values(array_unique($images));

/* PRODUCT VARIANTS */

$variants = pdRows($conn, "
    SELECT
        id,
        size_capacity,
        variant_label,
        image_path,
        price,
        stock_quantity
    FROM product_variants
    WHERE product_id = ?
    ORDER BY id ASC
", $productId);

if (!$variants) {
    $variants[] = [
        'id' => 0,
        'size_capacity' => 'Standard',
        'variant_label' => '',
        'image_path' => null,
        'price' => $product['price'],
        'stock_quantity' => $product['stock_quantity']
    ];
}

$selectedVariant = $variants[0];

foreach ($variants as $variant) {
    if ((int) $variant['stock_quantity'] > 0) {
        $selectedVariant = $variant;
        break;
    }
}

$totalStock = array_sum(array_map(
    static fn(array $variant): int => (int) $variant['stock_quantity'],
    $variants
));

// Size-specific photos use the first gallery slot; model and lineup stay next.
$sizeImages = [];
foreach ($variants as $variant) {
    if (!empty($variant['image_path'])) $sizeImages[] = pdImage($variant['image_path']);
}
$images = array_values(array_filter($images,
    static fn(string $image, int $index): bool => $index === 0 || !in_array($image, $sizeImages, true),
    ARRAY_FILTER_USE_BOTH
));
if (!empty($selectedVariant['image_path'])) $images[0] = pdImage($selectedVariant['image_path']);

/* SKIN TYPES */

$skinTypes = pdRows($conn, "
    SELECT st.skin_type_name
    FROM product_skin_types pst
    INNER JOIN skin_types st ON st.id = pst.skin_type_id
    WHERE pst.product_id = ?
    ORDER BY st.skin_type_name
", $productId);

/* SKIN CONCERNS */

$skinConcerns = pdRows($conn, "
    SELECT sc.concern_name, sc.description
    FROM product_concerns pc
    INNER JOIN skin_concerns sc ON sc.id = pc.concern_id
    WHERE pc.product_id = ?
    ORDER BY sc.concern_name
", $productId);

/* INGREDIENTS */

$ingredients = pdRows($conn, "
    SELECT i.ingredient_name, i.description
    FROM product_ingredients pi
    INNER JOIN ingredients i ON i.id = pi.ingredient_id
    WHERE pi.product_id = ?
    ORDER BY i.ingredient_name
", $productId);

/* KEY BENEFITS */

$benefits = pdRows($conn, "
    SELECT benefit_text
    FROM product_benefits
    WHERE product_id = ?
    ORDER BY sort_order ASC, id ASC
", $productId);

/* USAGE INSTRUCTIONS */

$usageSteps = preg_split(
    '/\r\n|\r|\n/',
    trim((string) ($product['usage_instructions'] ?? '')),
    -1,
    PREG_SPLIT_NO_EMPTY
) ?: [];

$usageSteps = array_values(array_filter(array_map(
    'trim',
    $usageSteps
)));

/* REVIEW SUMMARY */

$summaryRows = pdRows($conn, "
    SELECT
        COUNT(*) AS review_count,
        COALESCE(AVG(rating), 0) AS average_rating
    FROM product_reviews
    WHERE product_id = ?
      AND status = 'approved'
", $productId);

$reviewCount = (int) ($summaryRows[0]['review_count'] ?? 0);
$averageRating = (float) ($summaryRows[0]['average_rating'] ?? 0);

/* CUSTOMER REVIEWS */

$reviews = pdRows($conn, "
    SELECT
        r.id,
        r.rating,
        r.title,
        r.review_text,
        r.skin_type,
        r.verified_purchase,
        r.helpful_count,
        r.created_at,
        u.first_name,
        u.last_name
    FROM product_reviews r
    INNER JOIN users u ON u.id = r.user_id
    WHERE r.product_id = ?
      AND r.status = 'approved'
    ORDER BY r.created_at DESC, r.id DESC
", $productId);

/* REVIEW IMAGES */

$reviewImages = [];

if ($reviews) {
    $reviewIds = array_map(
        static fn(array $review): int => (int) $review['id'],
        $reviews
    );

    $placeholders = implode(',', array_fill(0, count($reviewIds), '?'));

    $stmt = StorefrontQueries::prepareReviewImages($conn, $placeholders);

    $types = str_repeat('i', count($reviewIds));
    $stmt->bind_param($types, ...$reviewIds);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $reviewImages[(int) $row['review_id']][] =
            str_starts_with(str_replace('\\', '/', (string) $row['image_path']), 'uploads/reviews/')
                ? BASE_URL . '/uploads/reviews/' . rawurlencode(basename(str_replace('\\', '/', (string) $row['image_path'])))
                : pdImage($row['image_path']);
    }

    $stmt->close();
}

/* REVIEW VOTES */

$userId = (int) ($_SESSION['user_id'] ?? 0);
$userVotes = [];

if ($userId > 0) {
    $stmt = StorefrontQueries::prepareReviewVotes($conn);

    $stmt->bind_param('ii', $userId, $productId);
    $stmt->execute();

    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
        $userVotes[(int) $row['review_id']] = $row['vote'];
    }

    $stmt->close();
}

/* CSRF TOKEN */

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/product.php';
