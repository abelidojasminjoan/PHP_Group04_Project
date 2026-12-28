<?php

/* =========================================================
   PUREVIA ADMIN - LOGIN ATTEMPTS
========================================================= */

require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/ip-address.php');
requirePureViaAdmin($conn);

$pageTitle = 'Login Attempts';


/* =========================================================
   LOAD LOGIN ATTEMPTS
========================================================= */

$loginAttempts = [];

$query = "
    SELECT
        la.id,
        la.user_id,
        la.email_attempted,
        la.ip_address,
        la.browser,
        la.successful,
        la.failure_reason,
        la.attempted_at
    FROM login_attempts AS la
    ORDER BY la.attempted_at DESC, la.id DESC
";

$result = SecurityQueries::queryStatement2($conn, $query);

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $loginAttempts[] = $row;
    }
}

$totalAttempts = count($loginAttempts);

?>
<?php
require PROJECT_ROOT . '/app/Views/admin/security/login_attempts.php';
