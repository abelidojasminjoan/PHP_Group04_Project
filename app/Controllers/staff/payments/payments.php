<?php

/* =========================================================
   PUREVIA STAFF - PAYMENTS
========================================================= */

session_start();

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = "Payments";


/* =========================================================
   STAFF ACCESS ONLY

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
   GET PAYMENTS
========================================================= */

$sql = "
    SELECT
        p.id,
        p.order_id,
        p.payment_method,
        p.amount,
        p.payment_status,
        p.transaction_reference,
        p.gateway_reference,
        p.verified_by,
        p.verified_at,
        p.created_at,

        o.order_number,

        u.first_name,
        u.last_name

    FROM payments AS p

    INNER JOIN orders AS o
        ON p.order_id = o.id

    INNER JOIN users AS u
        ON o.user_id = u.id

    ORDER BY
        p.created_at DESC,
        p.id DESC
";


$result = OrderQueries::queryStatement4($conn, $sql);

$payments = [];


if ($result) {

    while ($row = $result->fetch_assoc()) {

        $payments[] = $row;
    }
}


/* =========================================================
   TOTAL PAYMENTS
========================================================= */

$totalPayments = count($payments);


/* =========================================================
   GET AVAILABLE PAYMENT METHODS

   This makes the filter automatically match the methods
   currently stored in the database.
========================================================= */

$paymentMethods = [];


foreach ($payments as $payment) {

    $method = trim(
        $payment['payment_method'] ?? ''
    );


    if (
        $method !== '' &&
        !in_array(
            $method,
            $paymentMethods,
            true
        )
    ) {

        $paymentMethods[] = $method;
    }
}


sort($paymentMethods);

?>
<?php
require PROJECT_ROOT . '/app/Views/staff/payments/payments.php';
