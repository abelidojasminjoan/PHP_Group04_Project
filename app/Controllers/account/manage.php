<?php
declare(strict_types=1);
require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/csrf.php');
require_once (PROJECT_ROOT . '/app/Models/ManageAccount.php');
require_once (PROJECT_ROOT . '/app/Models/StaffPassword.php');
$authenticated = requireRole($conn, [1,2,4]);
$id = (int) $authenticated['id'];
$tab = ($_GET['tab'] ?? '') === 'password' ? 'password' : 'profile';
$editing = $tab === 'profile' && ($_GET['edit'] ?? '') === '1';
$error = ''; $old = [];
$url = BASE_URL . '/account/manage.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verifyCsrf();
    $action = $_POST['account_action'] ?? '';
    $tab = $action === 'password' ? 'password' : 'profile';
    try {
        if ($action === 'profile') {
            ManageAccount::profile($conn, $id, $_POST);
            $message = 'Your personal information has been updated.';
        } elseif ($action === 'password') {
            $_SESSION['session_version'] = ManageAccount::password($conn, $id, $_POST);
            session_regenerate_id(true);
            $message = 'Your password has been changed. Other sessions have been signed out.';
        } elseif ($action === 'photo' && is_array($_FILES['profile_photo'] ?? null)) {
            ManageAccount::photo($conn, $id, $_FILES['profile_photo']);
            $message = 'Your profile photo has been updated.';
        } else { throw new InvalidArgumentException('Choose a valid account action.'); }
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['manage_account_success'] = $message;
        header('Location: ' . $url . ($tab === 'password' ? '?tab=password' : ''), true, 303); exit;
    } catch (InvalidArgumentException|DomainException $exception) {
        $error = $exception->getMessage();
    } catch (Throwable $exception) {
        error_log('Manage Account failed: ' . get_class($exception));
        $error = 'Unable to save your changes. Please try again.';
    }
    if ($action === 'profile') { $editing = true; $old = $_POST; }
}
$user = ManageAccount::details($conn, $id);
$success = (string) ($_SESSION['manage_account_success'] ?? ''); unset($_SESSION['manage_account_success']);
$policy = securityPolicy($conn); $csrf = csrfToken();
$initials = mb_strtoupper(mb_substr($user['first_name'],0,1) . mb_substr($user['last_name'],0,1));
$photo = basename((string) ($user['profile_photo'] ?? ''));
$photoUrl = $photo !== '' && is_file(UPLOAD_PATH . '/profiles/' . $photo) ? BASE_URL . '/uploads/profiles/' . rawurlencode($photo) : '';
$emailParts = explode('@', $user['email'], 2);
$maskedEmail = mb_substr($emailParts[0],0,2) . '**********@' . ($emailParts[1] ?? '');
function maEsc(mixed $value): string { return pvHtml((string) ($value ?? '')); }
function maValue(string $key): string { global $old, $user; return maEsc(is_string($old[$key] ?? null) ? $old[$key] : ($user[$key] ?? '')); }
?>
<?php
require PROJECT_ROOT . '/app/Views/account/manage.php';
