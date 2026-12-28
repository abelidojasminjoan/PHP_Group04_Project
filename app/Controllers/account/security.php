<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');
$passwordPolicy = securityPolicy($conn);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userId = (int) ($_SESSION['user_id'] ?? 0);

if ($userId <= 0) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

function secEsc(mixed $value): string
{
    return pvHtml(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function secInitials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $first = strtoupper(substr($parts[0] ?? '', 0, 1));
    $last = count($parts) > 1
        ? strtoupper(substr(end($parts), 0, 1))
        : '';

    return $first . $last ?: 'U';
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

// =====================================================
// LOAD ACCOUNT
// =====================================================

$stmt = AccountQueries::prepareUsers4($conn);

$stmt->bind_param('i', $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    http_response_code(403);
    exit('Account not found.');
}

$fieldErrors = [];
$formError = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? null;
    if (!is_string($submittedToken) || !is_string($csrfToken) ||
        !hash_equals($csrfToken, $submittedToken)) {
        http_response_code(403);
        $formError = 'Invalid request. Please refresh and try again.';
    } else {
        $currentPassword = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
        $newPassword = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
        $confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

        if ($currentPassword === '') {
            $fieldErrors['current_password'] = 'Please enter your current password.';
        } elseif (!password_verify($currentPassword, (string) $user['password'])) {
            $fieldErrors['current_password'] = 'Your current password is incorrect.';
        }

        if ($newPassword === '') {
            $fieldErrors['new_password'] = 'Please create a new password.';
        } elseif ($passwordErrors = validatePureViaPassword($newPassword, $passwordPolicy)) {
            $fieldErrors['new_password'] = $passwordErrors[0];
        } elseif ($currentPassword !== '' && hash_equals($currentPassword, $newPassword)) {
            $fieldErrors['new_password'] = 'New password must be different from your current password.';
        }

        if ($confirmPassword === '') {
            $fieldErrors['confirm_password'] = 'Please confirm your new password.';
        } elseif ($newPassword !== $confirmPassword) {
            $fieldErrors['confirm_password'] = 'Passwords do not match.';
        }

        if (!$fieldErrors) {
            try {
                $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                // A concurrent password change must not be overwritten.
                $update = AccountQueries::prepareUsers5($conn);
                $oldHash = $user['password'];
                $update->bind_param('sis', $newHash, $userId, $oldHash);
                $update->execute();
                $changed = $update->affected_rows === 1;
                $update->close();
                if ($changed) {
                    session_regenerate_id(true);
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    $csrfToken = $_SESSION['csrf_token'];
                    $success = 'Your password has been updated successfully.';
                } else {
                    $formError = 'Your account changed. Please refresh and try again.';
                }
            } catch (Throwable $error) {
                error_log('Account password update failed: ' . $error->getMessage());
                $formError = 'Unable to update your password. Please try again.';
            }
        }
    }
}

// =====================================================
// ACCOUNT DISPLAY INFORMATION
// =====================================================

$firstName = trim((string) ($user['first_name'] ?? ''));
$lastName = trim((string) ($user['last_name'] ?? ''));

$name = trim($firstName . ' ' . $lastName);

if ($name === '') {
    $name = 'Customer';
}

$email = (string) $user['email'];

$initials = secInitials($name);
?>
<?php
require PROJECT_ROOT . '/app/Views/account/security.php';
