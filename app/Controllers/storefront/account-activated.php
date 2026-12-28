<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/app.php');

header('Cache-Control: no-store');

$activation = $_SESSION['account_activation'] ?? null;

if (
    !is_array($activation) ||
    ($activation['user_id'] ?? 0) !== ($_SESSION['pending_verification_user_id'] ?? null) ||
    !is_int($activation['completed_at'] ?? null) ||
    $activation['completed_at'] < time() - 1800
) {
    unset($_SESSION['account_activation']);
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

$message = 'Your email has been verified successfully! '
    . (($activation['email_sent'] ?? false) === true
        ? 'An activation email has been sent. Click the button in that email to activate your account and continue to login.'
        : 'The activation email could not be sent. Request a new code below to try again.');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = $_SESSION['otp_error'] ?? '';
unset($_SESSION['otp_error']);
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/account-activated.php';
