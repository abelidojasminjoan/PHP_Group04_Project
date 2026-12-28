<?php
/* =====================================================
   PUREVIA HEADER
===================================================== */

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');

$role = $_SESSION['role'] ?? 'guest';
$userName = $_SESSION['name'] ?? 'Guest';

$userInitial = '';

if ($role !== 'guest' && $userName !== '') {
    $userInitial = strtoupper(substr($userName, 0, 1));
}

/*
    cart count.
*/
$cartCount = 0;
$headerUserId = (int) ($_SESSION['user_id'] ?? 0);

if ($headerUserId > 0 && isset($conn) && $conn instanceof mysqli) {
    $stmt = StorefrontQueries::prepareCarts($conn);

    $stmt->bind_param('i', $headerUserId);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();
    $cartCount = (int) ($result['total'] ?? 0);

    $stmt->close();
}

?>
<?php
require PROJECT_ROOT . '/app/Views/partials/header.php';
