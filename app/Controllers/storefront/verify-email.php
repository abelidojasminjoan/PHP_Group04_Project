<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/db.php');

$userId = (int) ($_SESSION['pending_verification_user_id'] ?? 0);

if ($userId <= 0) {
    header('Location: ' . BASE_URL . '/register.php');
    exit;
}

$stmt = StorefrontQueries::prepareUsers($conn);
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user || $user['status'] !== 'pending') {
    unset($_SESSION['pending_verification_user_id']);
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

if (
    ($_SESSION['account_activation']['user_id'] ?? 0) === $userId &&
    ($_SESSION['account_activation']['completed_at'] ?? 0) >= time() - 1800
) {
    header('Location: ' . BASE_URL . '/account-activated.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = $_SESSION['otp_error'] ?? '';
$notice = $_SESSION['otp_notice'] ?? '';

unset($_SESSION['otp_error'], $_SESSION['otp_notice']);

function otpEscape(string $value): string {
    return pvHtml($value, ENT_QUOTES, 'UTF-8');
}
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/verify-email.php';
