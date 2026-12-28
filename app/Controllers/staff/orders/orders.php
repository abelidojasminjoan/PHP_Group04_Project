<?php

/* =========================================================
   PUREVIA STAFF - ORDERS
========================================================= */

session_start();

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = "Orders";


/* =========================================================
   STAFF ACCESS ONLY
   role_id:
   1 = Admin
   2 = Staff
   3 = Customer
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
   GET ORDERS
========================================================= */

$orders = [];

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

    FROM orders AS o

    INNER JOIN users AS u
        ON u.id = o.user_id

    ORDER BY
        o.created_at DESC,
        o.id DESC
";


$result = OrderQueries::queryStatement3($conn, $sql);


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
   COUNT OPEN ORDERS

   Open:
   - Pending
   - Confirmed
   - Processing
   - Preparing
   - Shipping
   - Shipped

   Closed:
   - Delivered
   - Completed
   - Cancelled
========================================================= */

$openOrders = 0;

foreach ($orders as $order) {

    $status = strtolower(
        trim($order['order_status'] ?? '')
    );

    if (
        !in_array(
            $status,
            [
                'delivered',
                'completed',
                'cancelled'
            ],
            true
        )
    ) {
        $openOrders++;
    }
}

?>
<?php
require PROJECT_ROOT . '/app/Views/staff/orders/orders.php';
