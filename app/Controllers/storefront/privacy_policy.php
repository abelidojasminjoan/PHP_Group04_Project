<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/app.php');

// Initialize the PHP session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Generate a CSRF token if one does not exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Base URL for website links
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/privacy_policy.php';
