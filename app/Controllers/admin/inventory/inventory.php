<?php
require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = 'Inventory';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once (PROJECT_ROOT . '/app/Core/role-check.php');
requirePureViaAdmin($conn);
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
function inventoryEscape(?string $value): string
{
    return pvHtml($value ?? '', ENT_QUOTES, 'UTF-8');
}

/* LOAD INVENTORY PER PRODUCT VARIANT */

$sql = "
    SELECT
        pv.id AS variant_id,
        p.id AS product_id,
        p.product_name AS product,
        p.product_code AS sku,
        c.category_name AS category,
        pv.size_capacity,
        pv.variant_label,
        pv.price,
        pv.stock_quantity AS stock,
        pv.low_stock_threshold AS threshold,
        pv.updated_at AS last_updated
    FROM product_variants AS pv
    INNER JOIN products AS p
        ON pv.product_id = p.id
    INNER JOIN categories AS c
        ON p.category_id = c.id
    ORDER BY
        p.product_name ASC,
        pv.id ASC
";


$result = InventoryQueries::queryStatement($conn, $sql);
$inventory = $result->fetch_all(MYSQLI_ASSOC);
$result->free();

$totalInventory = count($inventory);


/* CATEGORY FILTER OPTIONS */

$categories = [];

foreach ($inventory as $item) {
    if (!in_array($item['category'], $categories, true)) {
        $categories[] = $item['category'];
    }
}

sort($categories);

/*
 * Default low-stock threshold.
 * Change to 15 or another number as needed.
 */
$defaultThreshold = 15;

?>
<?php
require PROJECT_ROOT . '/app/Views/admin/inventory/inventory.php';
