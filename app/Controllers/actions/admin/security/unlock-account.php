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

$userId = filter_var(
    $_POST['user_id'] ?? null,
    FILTER_VALIDATE_INT
);

if ($userId === false || $userId === null || $userId <= 0) {
    securityRedirect('Invalid user account.', false);
}

try {
    $conn->begin_transaction();

    $stmt = SecurityQueries::prepareUsers($conn);

    $stmt->bind_param('i', $userId);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user) {
        $conn->rollback();
        securityRedirect('Account not found.', false);
    }

    $policy = securityPolicy($conn);
    if (!isPureViaLoginLocked($conn, $user, $policy)) {
        $conn->rollback();
        securityRedirect('This account is not locked.', false);
    }

    $stmt = SecurityQueries::prepareUsers2($conn);

    $stmt->bind_param('i', $userId);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new RuntimeException('Account unlock failed.');
    }

    $stmt->close();

    securityAudit(
        $conn,
        'unlock_account',
        'Administrator manually unlocked a user account.',
        $userId
    );

    $conn->commit();

    securityRedirect('Account unlocked successfully.');
} catch (Throwable $e) {
    $conn->rollback();
    error_log($e->getMessage());
    securityRedirect('Unable to unlock account.', false);
}
