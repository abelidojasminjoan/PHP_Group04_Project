<?php
require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

$stmt = AccountQueries::prepareUsers6($conn);

$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    http_response_code(403);
    exit('Access denied.');
}


function e(mixed $value): string
{
    return pvHtml(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}


$fullName = trim(
    $user['first_name'] . ' ' . $user['last_name']
);

$initials = strtoupper(
    substr($user['first_name'], 0, 1) .
    substr($user['last_name'], 0, 1)
);

$_SESSION['role'] = 'customer';
$_SESSION['name'] = $fullName;
$_SESSION['email'] = $user['email'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$fieldErrors = $_SESSION['profile_field_errors'] ?? [];
$oldProfile = $_SESSION['profile_old'] ?? [];
unset($_SESSION['profile_field_errors'], $_SESSION['profile_old']);
foreach (['first_name','last_name','phone'] as $field) {
    if (isset($oldProfile[$field]) && is_string($oldProfile[$field])) $user[$field] = $oldProfile[$field];
}
$error = $fieldErrors ? '' : (string) ($_SESSION['profile_error'] ?? '');
unset($_SESSION['profile_error']);
?>
<?php
require PROJECT_ROOT . '/app/Views/account/update_profile.php';
