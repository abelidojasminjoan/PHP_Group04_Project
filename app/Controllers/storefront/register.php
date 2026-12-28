<?php
require_once (PROJECT_ROOT . '/config/db.php');
$passwordPolicy = securityPolicy($conn);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = $_SESSION['register_error'] ?? '';
$fieldErrors = $_SESSION['register_errors'] ?? [];
$data = $_SESSION['register_data'] ?? [];

unset(
    $_SESSION['register_error'],
    $_SESSION['register_errors'],
    $_SESSION['register_data']
);

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


function escapeHtml(string $value): string {
    return pvHtml($value, ENT_QUOTES, 'UTF-8');
}
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/register.php';
