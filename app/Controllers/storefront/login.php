<?php
require_once (PROJECT_ROOT . '/config/db.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!empty($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? 'customer';

    if ($role === 'admin') {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
    } elseif ($role === 'staff') {
        header('Location: ' . BASE_URL . '/staff/dashboard.php');
    } elseif ($role === 'rider') {
        header('Location: ' . BASE_URL . '/rider/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . '/index.php');
    }
    exit;
}

$error = $_SESSION['login_error'] ?? '';
$fieldErrors = $_SESSION['login_errors'] ?? [];
$success = $_SESSION['login_success'] ?? '';
$email = $_SESSION['login_email'] ?? '';

unset(
    $_SESSION['login_error'],
    $_SESSION['login_errors'],
    $_SESSION['login_success'],
    $_SESSION['login_email']
);

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapeHtml(string $value): string{
    return pvHtml($value, ENT_QUOTES, 'UTF-8');
}
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/login.php';
