<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/app/Core/auth.php');
require_once (PROJECT_ROOT . '/app/Core/csrf.php');
require_once (PROJECT_ROOT . '/app/Models/StaffPassword.php');

$user = requireLogin($conn);
$userId = (int) $user['id'];
$policy = securityPolicy($conn);
$destination = BASE_URL . match ((int) $user['role_id']) {
    1 => '/admin/dashboard.php',
    2 => '/staff/dashboard.php',
    4 => '/rider/dashboard.php',
    default => '/index.php',
};

$stmt = AuthenticationQueries::prepareUsers($conn);
$stmt->bind_param('i', $userId);
$stmt->execute();
$passwordRecord = $stmt->get_result()->fetch_assoc();
$stmt->close();

$initialStaffPassword = $passwordRecord && pureViaStaffNeedsPasswordChange($passwordRecord + ['role_id' => $user['role_id']]);
if (!$passwordRecord || (!securityPasswordIsExpired($passwordRecord, $policy) && !$initialStaffPassword)) {
    header('Location: ' . $destination, true, 303);
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
    $password = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    $confirmation = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
    if (!password_verify($current, $passwordRecord['password'])) {
        $error = 'Your current password is incorrect.';
    } elseif ($errors = validatePureViaPassword($password, $policy)) {
        $error = $errors[0];
    } elseif (password_verify($password, $passwordRecord['password'])) {
        $error = 'New password must be different from your current password.';
    } elseif ((int) $user['role_id'] === 2 && (string) ($_ENV['STAFF_DEFAULT_PASSWORD'] ?? '') !== '' && hash_equals((string) $_ENV['STAFF_DEFAULT_PASSWORD'], $password)) {
        $error = 'Choose a personal password instead of the shared initial password.';
    } elseif ($password !== $confirmation) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $oldHash = $passwordRecord['password'];
            $update = AuthenticationQueries::prepareUsers2($conn);
            $update->bind_param('sis', $hash, $userId, $oldHash);
            $update->execute();
            $changed = $update->affected_rows === 1;
            $update->close();
            if ($changed) {
                session_regenerate_id(true);
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                header('Location: ' . $destination, true, 303);
                exit;
            }
            $error = 'Your account changed. Please refresh and try again.';
        } catch (Throwable $exception) {
            error_log('Password renewal failed: ' . $exception->getMessage());
            $error = 'Unable to update your password. Please try again.';
        }
    }
}
?>
<?php
require PROJECT_ROOT . '/app/Views/account/renew-password.php';
