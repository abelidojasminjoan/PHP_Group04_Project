<?php
declare(strict_types=1);
require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/ip-address.php');
requirePureViaAdmin($conn);
$pageTitle='Account Lockout Logs';
$policy=securityPolicy($conn);
$rows=SecurityQueries::queryAccountLockoutLogs($conn)->fetch_all(MYSQLI_ASSOC);
$browsers=[];
foreach($rows as $row) $browsers[$row['browser']]=$row['browser'];
natcasesort($browsers);
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/security/account_lockouts.php';
