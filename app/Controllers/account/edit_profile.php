<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/* =========================================
   AUTHENTICATION
========================================= */

if (empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

/* =========================================
   HELPER
========================================= */

function e(mixed $value): string {
    return pvHtml(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

/* =========================================
   FETCH CUSTOMER INFORMATION
========================================= */

$userId = (int) $_SESSION['user_id'];

$stmt = AccountQueries::prepareUsers2($conn);

$stmt->bind_param('i', $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    http_response_code(403);
    exit('Access denied.');
}

/* =========================================
   USER DISPLAY INFORMATION
========================================= */

$firstName = (string) $user['first_name'];
$lastName = (string) $user['last_name'];

$fullName = trim($firstName . ' ' . $lastName);

$initials = strtoupper(
    mb_substr($firstName, 0, 1) .
    mb_substr($lastName, 0, 1)
);

/* =========================================
   PROFILE PHOTO
========================================= */

$photoUrl = null;

if (!empty($user['profile_photo'])) {

    $filename = basename($user['profile_photo']);

    $photoPath = (PROJECT_ROOT . '/uploads/profiles/') . $filename;

    if (is_file($photoPath)) {

        $photoUrl = BASE_URL .
            '/uploads/profiles/' .
            rawurlencode($filename);
    }
}

/* =========================================
   SESSION AND CSRF
========================================= */

$_SESSION['role'] = 'customer';
$_SESSION['name'] = $fullName;
$_SESSION['email'] = $user['email'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* =========================================
   FLASH MESSAGES
========================================= */

$fieldErrors = $_SESSION['profile_field_errors'] ?? [];
$oldProfile = $_SESSION['profile_old'] ?? [];
$photoError = (string) ($_SESSION['profile_photo_error'] ?? '');
unset($_SESSION['profile_photo_error']);
unset($_SESSION['profile_field_errors'], $_SESSION['profile_old']);
foreach (['first_name','last_name','phone','gender','birth_date'] as $field) {
    if (isset($oldProfile[$field]) && is_string($oldProfile[$field])) $user[$field] = $oldProfile[$field];
}
$firstName = $user['first_name'];
$lastName = $user['last_name'];
$error = $fieldErrors ? '' : (string) ($_SESSION['profile_error'] ?? '');
$success = (string) ($_SESSION['profile_success'] ?? '');

unset(
    $_SESSION['profile_error'],
    $_SESSION['profile_success']
);

/* =========================================
   GENDER OPTIONS
========================================= */

$genderOptions = [
    'Female',
    'Male',
    'Non-binary',
    'Prefer not to say'
];

$currentGender = (string) ($user['gender'] ?? '');

?>
<?php
require PROJECT_ROOT . '/app/Views/account/edit_profile.php';
