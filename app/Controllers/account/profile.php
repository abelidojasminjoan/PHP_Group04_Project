<?php

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

function e(mixed $value): string {
    return pvHtml((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function maskEmail(string $email): string {
    $parts = explode('@', $email, 2);

    if (count($parts) !== 2) {
        return 'Not provided';
    }

    $name = $parts[0];
    $visible = substr($name, 0, min(2, strlen($name)));

    return $visible . '**********@' . $parts[1];
}

function maskPhone(?string $phone): string {
    $digits = preg_replace('/\D/', '', (string) $phone);

    if ($digits === '') {
        return 'Not provided';
    }

    return str_repeat('*', max(0, strlen($digits) - 2))
        . substr($digits, -2);
}

$userId = (int) $_SESSION['user_id'];

$stmt = AccountQueries::prepareUsers3($conn);

$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    http_response_code(403);
    exit('Access denied.');
}

$fullName = trim($user['first_name'] . ' ' . $user['last_name']);

$initials = strtoupper(
    mb_substr($user['first_name'], 0, 1) .
    mb_substr($user['last_name'], 0, 1)
);

$gender = trim((string) ($user['gender'] ?? ''));
$genderDisplay = $gender !== '' ? $gender : 'Not provided';

$birthDate = $user['birth_date'] ?? null;
$birthDisplay = $birthDate
    ? date('F j, Y', strtotime($birthDate))
    : 'Not provided';

$memberSince = date('Y-m-d', strtotime($user['created_at']));

$photoUrl = null;

if (!empty($user['profile_photo'])) {
    $filename = basename($user['profile_photo']);
    $photoPath = (PROJECT_ROOT . '/uploads/profiles/') . $filename;

    if (is_file($photoPath)) {
        $photoUrl = BASE_URL . '/uploads/profiles/' .
            rawurlencode($filename);
    }
}

$_SESSION['role'] = 'customer';
$_SESSION['name'] = $fullName;
$_SESSION['email'] = $user['email'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success = (string) ($_SESSION['profile_success'] ?? '');
$error = (string) ($_SESSION['profile_error'] ?? '');
$photoError = (string) ($_SESSION['profile_photo_error'] ?? '');
unset($_SESSION['profile_photo_error']);

unset($_SESSION['profile_success'], $_SESSION['profile_error']);
?>
<?php
require PROJECT_ROOT . '/app/Views/account/profile.php';
