<?php
require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Models/ProductData.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!productAdminAllowed($conn)) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$pageTitle = 'Products';

function productEscape(?string $value): string
{
    return pvHtml(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

if (empty($_SESSION['csrf_product'])) {
    $_SESSION['csrf_product'] = bin2hex(random_bytes(32));
}

/* CATEGORIES */

$categories = [];

$result = CatalogQueries::queryCategories($conn);

while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

/* SKIN TYPES, CONCERNS, INGREDIENTS */

function loadProductOptions(
    mysqli $conn,
    string $table,
    string $column
): array {
    $allowed = [
        'skin_types' => 'skin_type_name',
        'skin_concerns' => 'concern_name',
        'ingredients' => 'ingredient_name',
        'suitability_tags' => 'name'
    ];

    if (($allowed[$table] ?? null) !== $column) {
        throw new InvalidArgumentException('Invalid option source.');
    }

    $items = [];

    $result = CatalogQueries::queryStatement($conn, $column, $table);

    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    return $items;
}

$skinTypes = loadProductOptions(
    $conn,
    'skin_types',
    'skin_type_name'
);

$skinConcerns = CatalogQueries::queryProductConcernOptions($conn)->fetch_all(MYSQLI_ASSOC);

$ingredients = loadProductOptions(
    $conn,
    'ingredients',
    'ingredient_name'
);

$suitabilityTags = loadProductOptions($conn, 'suitability_tags', 'name');

/* PRODUCTS */

$products = [];

$result = CatalogQueries::queryProducts2($conn);

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$success = $_SESSION['product_success'] ?? '';
$error = $_SESSION['product_error'] ?? '';

unset(
    $_SESSION['product_success'],
    $_SESSION['product_error']
);
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/products/products.php';
