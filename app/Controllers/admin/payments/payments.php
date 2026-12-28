<?php

/* =========================================================
   PUREVIA ADMIN - PAYMENTS
========================================================= */

session_start();
require_once (PROJECT_ROOT . '/config/app.php');

$pageTitle = "Payments";


/* =========================================================
   TEMPORARY ADMIN SESSION
   Remove this later when final authentication is connected.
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


/* =========================================================
   GET PAYMENTS

   DATABASE COLUMNS:
   - id
   - order_id
   - payment_method
   - amount
   - payment_status
   - transaction_reference
   - gateway_reference
   - verified_by
   - verified_at
   - created_at
   - updated_at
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

    FROM payments p

    INNER JOIN orders o
        ON p.order_id = o.id

    INNER JOIN users u
        ON o.user_id = u.id

    ORDER BY p.created_at DESC
";

$result = OrderQueries::queryStatement2($conn, $sql);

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
   GET PAYMENT METHODS FOR FILTER
========================================================= */

$paymentMethods = [];

foreach ($payments as $payment) {

    $method = trim(
        $payment['payment_method'] ?? ''
    );

    if (
        $method !== '' &&
        !in_array($method, $paymentMethods, true)
    ) {
        $paymentMethods[] = $method;
    }
}

sort($paymentMethods);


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
require PROJECT_ROOT . '/app/Views/admin/payments/payments.php';
