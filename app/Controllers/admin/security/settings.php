<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/csrf.php');
require_once (PROJECT_ROOT . '/app/Models/security-policy.php');

$admin = requirePureViaAdmin($conn);

$pageTitle = 'Security Settings';
$settings = securityPolicy($conn);
$csrfToken = securityCsrfToken();

$lockedAccounts = [];

$sql = "
    SELECT
        u.id,
        u.role_id,
        u.first_name,
        u.last_name,
        u.email,
        u.status,
        u.failed_login_attempts,
        u.locked_until
    FROM users u
    WHERE u.status = 'locked'
       OR u.locked_until IS NOT NULL
       OR u.failed_login_attempts >= " . (int) $settings['max_login_attempts'] . "
    ORDER BY u.first_name ASC, u.last_name ASC
";

$result = SecurityQueries::queryStatement3($conn, $sql);

while ($row = $result->fetch_assoc()) {
    $lockedAccounts[] = $row;
}

$totalLockedAccounts = count($lockedAccounts);

$adminFirstName = $admin['first_name'] ?? 'Admin';
$adminLastName = $admin['last_name'] ?? '';
$adminEmail = $admin['email'] ?? '';
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/security/settings.php';
