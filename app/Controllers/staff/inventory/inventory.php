<?php

session_start();

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = "Inventory";


/* =========================================================
   STAFF ACCESS ONLY
========================================================= */

if (
    empty($_SESSION['user_id']) ||
    empty($_SESSION['role_id']) ||
    (int) $_SESSION['role_id'] !== 2
) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}


/* =========================================================
   INVENTORY SETTINGS
========================================================= */

/*
    Your database currently does not have a
    low_stock_threshold column.

    For now, PureVia uses 15 as the low-stock threshold.
*/

$defaultThreshold = 15;


/* =========================================================
   LOAD INVENTORY FROM DATABASE
========================================================= */

$inventory = [];


/*
    IMPORTANT:

    We only retrieve fields that belong to the existing
    products/categories structure.

    No:
        p.low_stock_threshold
        p.last_restocked_at
*/

$sql = "
    SELECT
        p.id,
        p.product_name,
        p.product_code,
        p.stock_quantity,
        p.updated_at,
        c.category_name

    FROM products AS p

    LEFT JOIN categories AS c
        ON c.id = p.category_id

    ORDER BY p.product_name ASC
";


$result = InventoryQueries::queryStatement2($conn, $sql);


while ($row = $result->fetch_assoc()) {

    $inventory[] = [

        'id' => (int) $row['id'],

        'product' => $row['product_name'],

        'sku' => $row['product_code'],

        'category' =>
            $row['category_name'] ?? 'Uncategorized',

        'stock' =>
            (int) $row['stock_quantity'],

        'threshold' =>
            $defaultThreshold,

        /*
            Because your database currently has no dedicated
            last_restocked_at field, updated_at is used here.

            If you later create proper restock history,
            this can be changed.
        */

        'last_restocked' =>
            $row['updated_at'] ?? null
    ];
}


/* =========================================================
   TOTAL RECORDS
========================================================= */

$totalInventory = count($inventory);


/* =========================================================
   LOAD CATEGORIES FOR FILTER
========================================================= */

$categories = [];

$categorySql = "
    SELECT
        category_name
    FROM categories
    ORDER BY category_name ASC
";

$categoryResult = InventoryQueries::queryStatement3($conn, $categorySql);


while ($category = $categoryResult->fetch_assoc()) {

    $categories[] = $category['category_name'];
}

?>
<?php
require PROJECT_ROOT . '/app/Views/staff/inventory/inventory.php';
