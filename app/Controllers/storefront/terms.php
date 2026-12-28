<?php
declare(strict_types=1);

/* =========================================
   PUREVIA - TERMS AND CONDITIONS
   Public Information Page
========================================= */

require_once (PROJECT_ROOT . '/config/app.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$baseUrl = htmlspecialchars(
    BASE_URL,
    ENT_QUOTES,
    'UTF-8'
);
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/terms.php';
