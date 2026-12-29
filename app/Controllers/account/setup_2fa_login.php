<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

if (!securityTwoFactorEnabled($conn)) {
    header('Location: ' . BASE_URL . '/login.php', true, 303);
    exit;
}

header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');

$loginUrl = BASE_URL . '/login.php';
$continueUrl = BASE_URL . '/index.php';
$setupSecret = '';
$setupUri = '';

// Display recovery codes after successful enrollment.
$showRecovery = (
    !empty($_SESSION['2fa_verified']) &&
    !empty($_SESSION['user_id']) &&
    is_array($_SESSION['2fa_recovery_display'] ?? null)
);

if ($showRecovery) {
    $recoveryCodes = $_SESSION['2fa_recovery_display'];
    unset($_SESSION['2fa_recovery_display']);

    $role = $_SESSION['role'] ?? 'customer';

    $continueUrl = match ($role) {
        'admin' => BASE_URL . '/admin/dashboard.php',
        'staff' => BASE_URL . '/staff/dashboard.php',
        'rider' => BASE_URL . '/rider/dashboard.php',
        default => BASE_URL . '/index.php'
    };

} else {
    $userId = (int) (
        $_SESSION['pending_2fa_user_id'] ?? 0
    );

    $started = (int) (
        $_SESSION['pending_2fa_started'] ?? 0
    );

    if (
        $userId <= 0 ||
        $started <= 0 ||
        $started > time() ||
        time() - $started > 300
    ) {
        header('Location: ' . $loginUrl);
        exit;
    }

    $stmt = AuthenticationQueries::prepareUsers3($conn);

    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user || $user['totp_enabled_at'] !== null) {
        header('Location: ' . $loginUrl);
        exit;
    }

    $setupSecret = $_SESSION['2fa_setup_secret'] ?? '';
    $setupUserId = (int) (
        $_SESSION['2fa_setup_user_id'] ?? 0
    );

    $setupExpires = (int) (
        $_SESSION['2fa_setup_expires'] ?? 0
    );

    if (
        !is_string($setupSecret) ||
        $setupUserId !== $userId ||
        $setupExpires <= time()
    ) {
        $setupSecret = '';

        unset(
            $_SESSION['2fa_setup_secret'],
            $_SESSION['2fa_setup_user_id'],
            $_SESSION['2fa_setup_expires'],
            $_SESSION['2fa_setup_attempts']
        );
    }

    if ($setupSecret !== '') {
        $setupUri = 'otpauth://totp/' . rawurlencode('PureVia:' . $user['email']) . '?' .
            http_build_query([
                'secret' => $setupSecret,
                'issuer' => 'PureVia',
                'algorithm' => 'SHA1',
                'digits' => 6,
                'period' => 30,
            ], '', '&', PHP_QUERY_RFC3986);
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = (string) ($_SESSION['2fa_error'] ?? '');
unset($_SESSION['2fa_error']);

function pvSetupEsc(string $value): string
{
    return pvHtml(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
<?php
require PROJECT_ROOT . '/app/Views/account/setup_2fa_login.php';
