<?php
require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/csrf.php');
require_once (PROJECT_ROOT . '/app/Models/AdminUser.php');

$currentUser = requirePureViaAdmin($conn);
$pageTitle = 'Users';
$users = AdminUser::all($conn);


$totalUsers = count($users);
if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/users/users.php';
