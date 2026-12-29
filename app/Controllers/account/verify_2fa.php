<?php
declare(strict_types=1);

// PUREVIA - TWO-FACTOR LOGIN VERIFICATION

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

if (!securityTwoFactorEnabled($conn)) {
    header('Location: ' . BASE_URL . '/login.php', true, 303);
    exit;
}
require_once (PROJECT_ROOT . '/app/Services/two_factor_auth.php');
require_once (PROJECT_ROOT . '/app/Models/complete_2fa_login.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

$loginUrl = BASE_URL . '/login.php';

$pendingUserId = (int) (
    $_SESSION['pending_2fa_user_id'] ?? 0
);

$pendingStarted = (int) (
    $_SESSION['pending_2fa_started'] ?? 0
);

// Require a valid, unexpired challenge.
if (
    $pendingUserId <= 0 ||
    $pendingStarted <= 0 ||
    $pendingStarted > time() ||
    time() - $pendingStarted > 300
) {
    unset(
        $_SESSION['pending_2fa_user_id'],
        $_SESSION['pending_2fa_started'],
        $_SESSION['pending_2fa_attempts']
    );

    header('Location: ' . $loginUrl);
    exit;
}

if (
    !isset($_SESSION['csrf_token']) ||
    !is_string($_SESSION['csrf_token'])
) {
    $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));
}

$error = '';
$remainingAttempts = max(
    0,
    5 - (int) (
        $_SESSION['pending_2fa_attempts'] ?? 0
    )
);

// Process verification form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $csrf = $_POST['csrf_token'] ?? '';

    if (
        !is_string($csrf) ||
        !hash_equals($_SESSION['csrf_token'], $csrf)
    ) {
        http_response_code(403);
        exit('Invalid security request.');
    }

    $submitted = $_POST['verification_code'] ?? '';
    $code = is_string($submitted)
        ? strtoupper(trim($submitted))
        : '';

    $attempts = (int) (
        $_SESSION['pending_2fa_attempts'] ?? 0
    );

    if ($attempts >= 5) {
        unset(
            $_SESSION['pending_2fa_user_id'],
            $_SESSION['pending_2fa_started'],
            $_SESSION['pending_2fa_attempts']
        );

        header('Location: ' . $loginUrl, true, 303);
        exit;
    }

    $_SESSION['pending_2fa_attempts'] = $attempts + 1;

    $authenticated = false;
    $user = null;
    $transactionStarted = false;

    try {
        $conn->begin_transaction();
        $transactionStarted = true;

        // Lock the customer record while verifying.
        $stmt = AuthenticationQueries::prepareUsers4($conn);

        $stmt->bind_param('i', $pendingUserId);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && !empty($user['totp_secret'])) {

            // Six-digit authenticator code.
            if (preg_match('/^[0-9]{6}$/D', $code)) {

                $secret = pvDecryptSecret(
                    $user['totp_secret']
                );

                $step = pvVerifyTotp(
                    $secret,
                    $code,
                    (int) $user['totp_last_step']
                );

                if ($step !== null) {
                    $stmt = AuthenticationQueries::prepareUsers5($conn);

                    $stmt->bind_param(
                        'iii',
                        $step,
                        $pendingUserId,
                        $step
                    );

                    $stmt->execute();

                    $authenticated =
                        $stmt->affected_rows === 1;

                    $stmt->close();
                }

            // Ten-character recovery code.
            } elseif (
                preg_match('/^[A-F0-9]{10}$/D', $code)
            ) {

                $stmt = AuthenticationQueries::prepareUserTotpRecoveryCodes($conn);

                $stmt->bind_param('i', $pendingUserId);
                $stmt->execute();

                $recoveryCodes = $stmt
                    ->get_result()
                    ->fetch_all(MYSQLI_ASSOC);

                $stmt->close();

                foreach ($recoveryCodes as $recovery) {

                    if (!password_verify(
                        $code,
                        $recovery['code_hash']
                    )) {
                        continue;
                    }

                    $recoveryId = (int) $recovery['id'];

                    $stmt = AuthenticationQueries::prepareUserTotpRecoveryCodes2($conn);

                    $stmt->bind_param('i', $recoveryId);
                    $stmt->execute();

                    $authenticated =
                        $stmt->affected_rows === 1;

                    $stmt->close();
                    break;
                }
            }
        }

        if ($authenticated) {
            $conn->commit();
        } else {
            $conn->rollback();
        }

        $transactionStarted = false;

    } catch (Throwable $exception) {

        if ($transactionStarted) {
            $conn->rollback();
        }

        error_log('PureVia two-factor verification failed.');
        $authenticated = false;
    }

    if ($authenticated && $user) {

    try {
        $redirect = pvCompleteTwoFactorLogin(
            $conn,
            (int) $user['id']
        );

        header('Location: ' . $redirect, true, 303);
        exit;

    } catch (Throwable $error) {

        error_log(
            'PureVia login completion failed: ' .
            $error->getMessage()
        );

        $error =
            'Unable to complete login. Please sign in again.';

        unset(
            $_SESSION['pending_2fa_user_id'],
            $_SESSION['pending_2fa_started'],
            $_SESSION['pending_2fa_attempts']
        );

        header('Location: ' . $loginUrl, true, 303);
        exit;
    }
}

    $remainingAttempts = max(
        0,
        5 - (int) $_SESSION['pending_2fa_attempts']
    );

    $error = 'Invalid or expired verification code.';

    if ($remainingAttempts === 0) {
        unset(
            $_SESSION['pending_2fa_user_id'],
            $_SESSION['pending_2fa_started'],
            $_SESSION['pending_2fa_attempts']
        );

        $error =
            'Too many failed attempts. Please sign in again.';
    }
}

// Escape user-controlled text for HTML.
function pvVerifyEsc(string $value): string
{
    return pvHtml(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
<?php
require PROJECT_ROOT . '/app/Views/account/verify_2fa.php';
