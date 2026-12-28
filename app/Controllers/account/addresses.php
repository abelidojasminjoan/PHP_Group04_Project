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

function e(mixed $value): string
{
    return pvHtml(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$userId = (int) $_SESSION['user_id'];

/* AUTHORIZED CUSTOMER */
$stmt = AccountQueries::prepareUsers($conn);
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    http_response_code(403);
    exit('Access denied.');
}

$fullName = trim(
    $user['first_name'] . ' ' . $user['last_name']
);

$initials = strtoupper(
    mb_substr($user['first_name'], 0, 1) .
    mb_substr($user['last_name'], 0, 1)
);

/* LOAD CUSTOMER ADDRESSES */
$stmt = AccountQueries::prepareUserAddresses($conn);
$stmt->bind_param('i', $userId);
$stmt->execute();
$addresses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

/* CSRF */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* FLASH MESSAGES */
$success = (string) ($_SESSION['address_success'] ?? '');
$error = (string) ($_SESSION['address_error'] ?? '');
$fieldErrors = $_SESSION['address_field_errors'] ?? [];
$oldAddress = $_SESSION['address_old'] ?? [];
unset($_SESSION['address_field_errors'], $_SESSION['address_old']);
if ($fieldErrors) $error = '';

unset(
    $_SESSION['address_success'],
    $_SESSION['address_error']
);

/* EDIT / OPEN MODAL */
$editId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
) ?: 0;

$openModal = isset($_GET['add']) || $editId > 0;
$editAddress = null;

if ($editId > 0) {
    foreach ($addresses as $address) {
        if ((int) $address['id'] === $editId) {
            $editAddress = $address;
            break;
        }
    }

    if (!$editAddress) {
        $openModal = false;
        $error = 'Address not found.';
    }
}

/* DEFAULT FORM */
$defaultForm = [
    'id' => 0,
    'recipient_first_name' => $user['first_name'],
    'recipient_last_name' => $user['last_name'],
    'phone' => $user['phone'] ?? '',
    'country' => 'Philippines',
    'province' => '',
    'city' => '',
    'barangay' => '',
    'postal_code' => '',
    'address_line1' => '',
    'address_line2' => '',
    'address_label' => 'Home',
    'is_default' => count($addresses) === 0 ? 1 : 0
];

$initialForm = $editAddress ?? $defaultForm;
if ($oldAddress && (int) ($oldAddress['id'] ?? 0) === (int) ($editAddress['id'] ?? 0)) {
    $initialForm = array_replace($initialForm, $oldAddress);
    $openModal = true;
}

/* DATA FOR EDIT MODAL */
$addressJson = [];

foreach ($addresses as $address) {
    $addressJson[(string) $address['id']] = [
        'id' => (int) $address['id'],
        'recipient_first_name' => $address['recipient_first_name'],
        'recipient_last_name' => $address['recipient_last_name'],
        'phone' => $address['phone'],
        'country' => $address['country'],
        'province' => $address['province'],
        'city' => $address['city'],
        'barangay' => $address['barangay'],
        'postal_code' => $address['postal_code'],
        'address_line1' => $address['address_line1'],
        'address_line2' => $address['address_line2'],
        'address_label' => in_array(
            $address['address_label'],
            ['Home', 'Office'],
            true
        ) ? $address['address_label'] : 'Home',
        'is_default' => (int) $address['is_default']
    ];
}

$jsonFlags = JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT;
?>
<?php
require PROJECT_ROOT . '/app/Views/account/addresses.php';
