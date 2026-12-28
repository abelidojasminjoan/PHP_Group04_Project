<?php

session_start();

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Models/StaffPassword.php');


/* =========================================================
   REQUIRE LOGIN
========================================================= */

if (empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];


/* =========================================================
   VERIFY STAFF ACCOUNT + GET STAFF NAME
========================================================= */

$stmt = StorefrontQueries::prepareUsers3($conn);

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

$staffFirstName = $staffUser['first_name'];
$staffPasswordWarning = pureViaStaffNeedsPasswordChange($staffUser);


/* =========================================================
   DASHBOARD COUNTS
========================================================= */


/* ---------------------------------------------------------
   OPEN ORDERS
--------------------------------------------------------- */

$openOrders = 0;

$result = StorefrontQueries::queryOrders4($conn);

if ($result) {
    $row = $result->fetch_assoc();
    $openOrders = (int) $row['total'];
}


/* ---------------------------------------------------------
   PENDING PAYMENTS
--------------------------------------------------------- */

$pendingPayments = 0;

$result = StorefrontQueries::queryPayments($conn);

if ($result) {
    $row = $result->fetch_assoc();
    $pendingPayments = (int) $row['total'];
}


/* ---------------------------------------------------------
   TOTAL PRODUCTS
--------------------------------------------------------- */

$totalProducts = 0;

$result = StorefrontQueries::queryProducts($conn);

if ($result) {
    $row = $result->fetch_assoc();
    $totalProducts = (int) $row['total'];
}


/* ---------------------------------------------------------
   TOTAL ORDERS
--------------------------------------------------------- */

$totalOrders = 0;

$result = StorefrontQueries::queryOrders5($conn);

if ($result) {
    $row = $result->fetch_assoc();
    $totalOrders = (int) $row['total'];
}


/* ---------------------------------------------------------
   LOW STOCK COUNT
   1 - 10 = LOW STOCK
--------------------------------------------------------- */

$lowStockCount = 0;

$result = StorefrontQueries::queryProducts2($conn);

if ($result) {
    $row = $result->fetch_assoc();
    $lowStockCount = (int) $row['total'];
}


/* =========================================================
   RECENT ORDERS
   SHOW MAXIMUM OF 5
========================================================= */

$recentOrders = [];

$sql = "
    SELECT
        o.id,
        o.order_number,
        o.total_amount,
        o.order_status,
        o.created_at,
        u.first_name,
        u.last_name
    FROM orders AS o
    INNER JOIN users AS u
        ON u.id = o.user_id
    ORDER BY o.created_at DESC
    LIMIT 5
";

$result = StorefrontQueries::queryStatement3($conn, $sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recentOrders[] = $row;
    }
}


/* =========================================================
   LOW STOCK PRODUCTS
   SHOW MAXIMUM OF 5
========================================================= */

$lowStockProducts = [];

$sql = "
    SELECT
        id,
        product_name,
        stock_quantity
    FROM products
    WHERE stock_quantity <= 10
      AND stock_quantity > 0
    ORDER BY stock_quantity ASC,
             product_name ASC
    LIMIT 5
";

$result = StorefrontQueries::queryStatement4($conn, $sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $lowStockProducts[] = $row;
    }
}


$pageTitle = 'Staff Dashboard';

?>
<?php
require PROJECT_ROOT . '/app/Views/staff/dashboard.php';
