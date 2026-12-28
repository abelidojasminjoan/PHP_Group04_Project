<?php
require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = 'Shop All Products | PureVia';


/* =========================================
   HELPERS - FIXED
========================================= */

/**
 * Escape values safely for HTML output.
 */
function shopEscape(mixed $value): string
{
    return pvHtml(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

/**
 * Resolve product image paths safely.
 */
function shopImage(?string $path): string
{
    $fallback = BASE_URL .
        '/assets/images/products/default-product.jpg';

    $path = trim($path ?? '');

    if ($path === '') {
        return $fallback;
    }

    // Allow only valid HTTP or HTTPS URLs.
    if (filter_var($path, FILTER_VALIDATE_URL)) {

        $scheme = strtolower(
            (string) parse_url($path, PHP_URL_SCHEME)
        );

        return in_array(
            $scheme,
            ['http', 'https'],
            true
        ) ? $path : $fallback;
    }

    // Extract filename from stored path.
    $filename = basename(
        str_replace('\\', '/', $path)
    );

    if (
        $filename === '.' ||
        $filename === '..' ||
        $filename === ''
    ) {
        return $fallback;
    }

    // Verify local product image exists.
    $fullPath = (PROJECT_ROOT . '/uploads/products/') .
        $filename;

    if (is_file($fullPath)) {
        return BASE_URL .
            '/uploads/products/' .
            rawurlencode($filename);
    }

    return $fallback;
}

/**
 * Fetch database query results.
 */
function shopFetchAll(
    mysqli $conn,
    string $sql
): array {
    $result = StorefrontQueries::queryStatement2($conn, $sql);

    if (!$result) {
        throw new RuntimeException(
            'Unable to load shop data.'
        );
    }

    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Normalize comma-separated numeric IDs.
 */
function shopIds(?string $value): string
{
    if (empty($value)) {
        return '';
    }

    $ids = array_map(
        'trim',
        explode(',', $value)
    );

    $ids = array_filter(
        $ids,
        static fn(string $id): bool =>
            ctype_digit($id)
    );

    return implode(',', $ids);
}


/* =========================================
   CSRF TOKEN
========================================= */

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

/* =========================================
   CURRENT CUSTOMER SKIN PROFILE
========================================= */

$userId = (int) ($_SESSION['user_id'] ?? 0);

$customerSkinTypeId = 0;
$customerConcernIds = [];

if ($userId > 0) {

    $stmt = StorefrontQueries::prepareSkinProfiles($conn);

    $stmt->bind_param('i', $userId);
    $stmt->execute();

    $profile = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($profile) {
        $customerSkinTypeId = (int) ($profile['skin_type_id'] ?? 0);
    }

    $stmt = StorefrontQueries::prepareSkinProfileConcerns($conn);

    $stmt->bind_param('i', $userId);
    $stmt->execute();

    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
        $customerConcernIds[] = (int) $row['concern_id'];
    }

    $stmt->close();
}

/* =========================================
   CATEGORIES
========================================= */

$categories = shopFetchAll($conn, "
    SELECT id, category_name
    FROM categories
    WHERE status = 'active'
    ORDER BY category_name ASC
");

/* =========================================
   SKIN TYPES
========================================= */

$skinTypes = shopFetchAll($conn, "
    SELECT id, skin_type_name
    FROM skin_types
    ORDER BY skin_type_name ASC
");

/* =========================================
   SKIN CONCERNS
========================================= */

$skinConcerns = shopFetchAll($conn, "
    SELECT id, concern_name
    FROM skin_concerns
    ORDER BY concern_name ASC
");

/* =========================================
   PRODUCTS
========================================= */

$ingredients = shopFetchAll($conn, "
    SELECT id, ingredient_name
    FROM ingredients
    WHERE status = 'active'
    ORDER BY ingredient_name ASC
");

$products = shopFetchAll($conn, "
    SELECT
        p.id,
        p.category_id,
        p.product_name,
        p.product_code,
        p.description,
        p.price,
        p.image,
        p.stock_quantity,
        p.created_at,
        (
            SELECT pi.image_path FROM product_images pi
            WHERE pi.product_id = p.id
            ORDER BY pi.sort_order ASC, pi.id ASC
            LIMIT 1
        ) AS primary_image,
        (
            SELECT pi.image_path FROM product_images pi
            WHERE pi.product_id = p.id
            ORDER BY pi.sort_order ASC, pi.id ASC
            LIMIT 1 OFFSET 1
        ) AS secondary_image,

        c.category_name,

        COALESCE((
            SELECT SUM(pv.stock_quantity)
            FROM product_variants pv
            WHERE pv.product_id = p.id
        ), p.stock_quantity) AS display_stock,

        (
            SELECT GROUP_CONCAT(DISTINCT pst.skin_type_id)
            FROM product_skin_types pst
            WHERE pst.product_id = p.id
        ) AS skin_type_ids,

        (
            SELECT GROUP_CONCAT(DISTINCT pc.concern_id)
            FROM product_concerns pc
            WHERE pc.product_id = p.id
        ) AS concern_ids,
        (
            SELECT GROUP_CONCAT(DISTINCT pin.ingredient_id)
            FROM product_ingredients pin
            WHERE pin.product_id = p.id
        ) AS ingredient_ids,

        (
            SELECT COUNT(*)
            FROM product_reviews pr
            WHERE pr.product_id = p.id
              AND pr.status = 'approved'
        ) AS review_count,

        (
            SELECT COALESCE(AVG(pr.rating), 0)
            FROM product_reviews pr
            WHERE pr.product_id = p.id
              AND pr.status = 'approved'
        ) AS average_rating,

        (
            SELECT COUNT(*)
            FROM order_items oi
            INNER JOIN orders o
                ON o.id = oi.order_id
            WHERE oi.product_id = p.id
              AND o.order_status IN ('delivered', 'completed')
        ) AS sales_count

    FROM products p
    INNER JOIN categories c
        ON c.id = p.category_id

    WHERE p.status = 'active'
      AND c.status = 'active'

    ORDER BY p.created_at DESC, p.id DESC
");


/* =========================================
   SEARCH PRODUCTS BY NAME / CATEGORY
========================================= */

$searchQuery = trim((string) ($_GET['q'] ?? ''));

if ($searchQuery !== '') {

    $products = array_values(
        array_filter(
            $products,
            static function (array $product) use ($searchQuery): bool {

                $searchableText = implode(' ', [
                    (string) ($product['product_name'] ?? ''),
                    (string) ($product['category_name'] ?? ''),
                    (string) ($product['description'] ?? '')
                ]);

                return mb_stripos(
                    $searchableText,
                    $searchQuery
                ) !== false;
            }
        )
    );
}




/* =========================================
   PRODUCT VARIANTS
========================================= */

$productVariants = [];

$variantRows = shopFetchAll($conn, "
    SELECT
        pv.id,
        pv.product_id,
        pv.size_capacity,
        pv.variant_label,
        pv.price,
        pv.stock_quantity
    FROM product_variants pv
    INNER JOIN products p
        ON p.id = pv.product_id
    WHERE p.status = 'active'
    ORDER BY pv.product_id ASC, pv.id ASC
");

foreach ($variantRows as $variant) {
    $productVariants[(int) $variant['product_id']][] = $variant;
}

/* =========================================
   PRICE LIMIT
========================================= */

$maxPrice = 0;

foreach ($products as $product) {

    $productId = (int) $product['id'];
    $variants = $productVariants[$productId] ?? [];

    if ($variants) {
        foreach ($variants as $variant) {
            $maxPrice = max(
                $maxPrice,
                (float) $variant['price']
            );
        }
    } else {
        $maxPrice = max(
            $maxPrice,
            (float) $product['price']
        );
    }
}

$maxPrice = max(1, (int) ceil($maxPrice));

?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/shop.php';
