<?php

/* =========================================================
   PUREVIA ADMIN - ORDERS
========================================================= */

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require_once (PROJECT_ROOT . '/config/app.php');

$pageTitle = "Orders";


/* =========================================================
   TEMPORARY ADMIN SESSION
   Remove when your login system is fully connected
========================================================= */

$_SESSION['first_name'] =
    $_SESSION['first_name'] ?? 'Ava';

$_SESSION['last_name'] =
    $_SESSION['last_name'] ?? 'Santos';

$_SESSION['email'] =
    $_SESSION['email'] ?? 'admin@purevia.com';


/* =========================================================
   DATABASE
========================================================= */

require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/csrf.php');
require_once (PROJECT_ROOT . '/app/Models/AdminOrder.php');
requirePureViaAdmin($conn);
$csrfToken = csrfToken();


/* =========================================================
   GET ORDERS
========================================================= */

$sql = "
    SELECT
        o.id,
        o.order_number,
        o.total_amount,
        o.order_status,
        o.payment_status,
        o.created_at,
        u.first_name,
        u.last_name
    FROM orders o
    INNER JOIN users u
        ON o.user_id = u.id
    ORDER BY o.created_at DESC
";

$result = OrderQueries::queryStatement($conn, $sql);

$orders = [];

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $orders[] = $row;

    }

}


/* =========================================================
   TOTAL ORDERS
========================================================= */

$totalOrders = count($orders);


/* =========================================================
   ADMIN INFORMATION
========================================================= */

$adminFirstName =
    $_SESSION['first_name'] ?? 'Admin';

$adminLastName =
    $_SESSION['last_name'] ?? 'User';

$adminEmail =
    $_SESSION['email'] ?? 'admin@purevia.com';

$adminName = trim(
    $adminFirstName . ' ' . $adminLastName
);

$adminInitial = strtoupper(
    substr($adminFirstName, 0, 1)
);

?>
<?php
require PROJECT_ROOT . '/app/Views/admin/orders/orders.php';
