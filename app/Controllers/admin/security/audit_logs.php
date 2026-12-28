<?php

/* =========================================================
   PUREVIA ADMIN - AUDIT LOGS
========================================================= */

require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/ip-address.php');
requirePureViaAdmin($conn);

$pageTitle = 'Audit Logs';


/* =========================================================
   LOAD AUDIT LOGS

   LEFT JOIN is important because audit_logs.user_id
   is allowed to be NULL.
========================================================= */

$auditLogs = [];

$sql = "
    SELECT
        al.id,
        al.user_id,
        al.action,
        al.module,
        al.record_id,
        al.description,
        al.ip_address,
        al.browser,
        al.created_at,

        u.first_name,
        u.last_name,
        u.email

    FROM audit_logs AS al

    LEFT JOIN users AS u
        ON al.user_id = u.id

    ORDER BY
        al.created_at DESC,
        al.id DESC
";

$result = SecurityQueries::queryStatement($conn, $sql);

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $auditLogs[] = $row;
    }
}

$totalLogs = count($auditLogs);


/* =========================================================
   GET UNIQUE ACTIONS
========================================================= */

$actions = [];

foreach ($auditLogs as $log) {

    $action = trim(
        (string) ($log['action'] ?? '')
    );

    if ($action !== '') {

        $actions[strtolower($action)] = $action;
    }
}

ksort($actions);


/* =========================================================
   GET UNIQUE MODULES
========================================================= */

$modules = [];

foreach ($auditLogs as $log) {

    $module = trim(
        (string) ($log['module'] ?? '')
    );

    if ($module !== '') {

        $modules[strtolower($module)] = $module;
    }
}

ksort($modules);

?>
<?php
require PROJECT_ROOT . '/app/Views/admin/security/audit_logs.php';
