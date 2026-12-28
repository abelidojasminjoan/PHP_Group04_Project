<?php

session_start();

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = 'Products';


/* =========================================================
   REQUIRE LOGIN
========================================================= */

if (empty($_SESSION['user_id'])) {

    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];


/* =========================================================
   VERIFY STAFF ACCOUNT
========================================================= */

$stmt = CatalogQueries::prepareUsers7($conn);

$stmt->bind_param('i', $userId);
$stmt->execute();

$result = $stmt->get_result();

$staffUser = $result->fetch_assoc();

$stmt->close();


if (
    !$staffUser ||
    strtolower($staffUser['status']) !== 'active' ||
    strtolower($staffUser['role_name']) !== 'staff'
) {

    header('Location: ' . BASE_URL . '/index.php');
    exit;
}


/* =========================================================
   LOAD PRODUCTS FROM DATABASE
========================================================= */

$products = [];


/*
    Uses the same fields already used by your dashboard:

    products.id
    products.product_name
    products.product_code
    products.category_id
    products.price
    products.stock_quantity
    products.status
    products.image

    categories.id
    categories.category_name
*/

$sql = "
    SELECT
        p.id,
        p.product_name,
        p.product_code,
        p.price,
        p.stock_quantity,
        p.status,
        p.image,

        c.category_name

    FROM products AS p

    LEFT JOIN categories AS c
        ON c.id = p.category_id

    ORDER BY
        p.product_name ASC
";

$result = CatalogQueries::queryStatement2($conn, $sql);

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $row['variants'] = [];

        $products[$row['id']] = $row;
    }
}


/* =========================================================
   LOAD PRODUCT VARIANTS / SIZES

   Use the size column maintained by Add/Edit Product.
========================================================= */

if (!empty($products)) {

    $variantResult = CatalogQueries::queryProductVariants($conn);

    if ($variantResult) {

        while ($variant = $variantResult->fetch_assoc()) {

            $productId = (int) $variant['product_id'];

            if (isset($products[$productId])) {

                $variantName = trim(
                    (string) $variant['variant_name']
                );

                if (
                    $variantName !== '' &&
                    !in_array(
                        $variantName,
                        $products[$productId]['variants'],
                        true
                    )
                ) {

                    $products[$productId]['variants'][] =
                        $variantName;
                }
            }
        }
    }
}


/* =========================================================
   RESET ARRAY KEYS
========================================================= */

$products = array_values($products);

$totalProducts = count($products);


/* =========================================================
   GET CATEGORIES FOR FILTER
========================================================= */

$categories = [];

$categoryResult = CatalogQueries::queryCategories2($conn);

if ($categoryResult) {

    while ($category = $categoryResult->fetch_assoc()) {

        $categories[] = $category;
    }
}


/* =========================================================
   IMAGE HELPER
========================================================= */

function staffProductImage(?string $image): string
{
    if (empty($image)) {

        return BASE_URL . '/assets/images/product-placeholder.png';
    }

    /*
       Already a full URL.
    */

    if (
        str_starts_with($image, 'http://') ||
        str_starts_with($image, 'https://')
    ) {

        return $image;
    }


    /*
       Already starts with project BASE_URL.
    */

    if (
        defined('BASE_URL') &&
        str_starts_with($image, BASE_URL)
    ) {

        return $image;
    }


    /*
       Already starts from assets/
    */

    if (str_starts_with($image, 'assets/')) {

        return BASE_URL . '/' . $image;
    }


    /*
       Starts with /assets/
    */

    if (str_starts_with($image, '/assets/')) {

        return BASE_URL . $image;
    }


    /*
       Assume database only contains filename.
       Example:
       cleanser.jpg
    */

    return BASE_URL .
        '/assets/images/products/' .
        ltrim($image, '/');
}

?>
<?php
require PROJECT_ROOT . '/app/Views/staff/products/products.php';
