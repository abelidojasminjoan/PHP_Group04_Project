<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/csrf.php');
require_once (PROJECT_ROOT . '/app/Models/security-policy.php');

requirePureViaAdmin($conn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

verifySecurityCsrf();

$length = filter_var(
    $_POST['password_min_length'] ?? null,
    FILTER_VALIDATE_INT
);

if (
    $length === false || $length === null || $length < 8 || $length > 64
) {
    securityRedirect('Invalid password policy values.', false);
}

$fields = [
    'require_uppercase' => 'password_require_uppercase',
    'require_lowercase' => 'password_require_lowercase',
    'require_number' => 'password_require_number',
    'require_special_character' => 'password_require_special'
];

$values = [];
$counts = [];
$totalRequired = 0;

foreach ($fields as $column => $input) {
    $value = $_POST[$input] ?? null;

    if (!in_array($value, ['0', '1'], true)) {
        securityRedirect('Invalid password requirement.', false);
    }

    $values[$column] = (int) $value;
    $type = substr($column, strlen('require_'));
    $count = filter_var($_POST['password_min_' . $type] ?? null, FILTER_VALIDATE_INT);
    // Disabled count controls are not submitted; retain their previous value.
    if ($value === '0' && !isset($_POST['password_min_' . $type])) {
        $count = securityPolicy($conn)['min_' . $type];
    }
    if ($count === false || $count === null || $count < 1 || $count > 64) {
        securityRedirect('Minimum character counts must be between 1 and 64.', false);
    }
    $counts[$type] = $count;
    $totalRequired += (int) $value * $count;
}

$twoFactor = $_POST['require_otp'] ?? null;
if (!in_array($twoFactor, ['0', '1'], true)) {
    securityRedirect('Choose whether to require two-factor authentication.', false);
}
$twoFactor = (int) $twoFactor;

$expiry = filter_var($_POST['password_expiry_days'] ?? null, FILTER_VALIDATE_INT);
if ($expiry === false || $expiry === null || $expiry < 0 || $expiry > 365) {
    securityRedirect('Password expiration must be between 0 and 365 days.', false);
}
if ($totalRequired > 72) {
    securityRedirect('The combined character counts cannot exceed the 72-byte password limit.', false);
}

$timeout = filter_var($_POST['session_timeout_minutes'] ?? null, FILTER_VALIDATE_INT);
$maxAttempts = filter_var($_POST['max_login_attempts'] ?? null, FILTER_VALIDATE_INT);
if ($timeout === false || $timeout === null || $timeout < 1 || $timeout > 1440 ||
    $maxAttempts === false || $maxAttempts === null || $maxAttempts < 1 || $maxAttempts > 20) {
    securityRedirect('Session timeout must be 1-1440 minutes and maximum failed attempts must be 1-20.', false);
}

try {
    $conn->begin_transaction();
    $settingId = securitySettingsId($conn);

    $stmt = AuthenticationQueries::prepareSecuritySettings($conn);

    $stmt->bind_param(
        'iiiiiiiiiiiiii',
        $length,
        $values['require_uppercase'],
        $values['require_lowercase'],
        $values['require_number'],
        $values['require_special_character'],
        $counts['uppercase'],
        $counts['lowercase'],
        $counts['number'],
        $counts['special_character'],
        $expiry,
        $twoFactor,
        $timeout,
        $maxAttempts,
        $settingId
    );

    $stmt->execute();
    $stmt->close();

    securityAudit(
        $conn,
        'update_security_settings',
        'Administrator updated password policy, session timeout and maximum failed attempts; two-factor authentication ' . ($twoFactor ? 'enabled.' : 'disabled.'),
        $settingId
    );

    $conn->commit();

    securityRedirect('Security settings saved successfully.');
} catch (Throwable $e) {
    $conn->rollback();
    error_log($e->getMessage());
    securityRedirect('Unable to save security settings.', false);
}
