<?php
declare(strict_types=1);
/** SQL access for the Security feature. Controllers bind request values; SQL remains here. */
final class SecurityQueries
{
    /** Database operation used by admin/security/account_lockouts.php. */
    public static function queryAccountLockoutLogs(mysqli $connection)
    {
        return $connection->query("SELECT l.*,u.status AS current_status,u.failed_login_attempts,u.locked_until FROM account_lockout_logs l
    LEFT JOIN users u ON u.id=l.user_id ORDER BY l.locked_at DESC,l.id DESC");
    }

    /** Database operation used by admin/security/audit_logs.php. */
    public static function queryStatement(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by admin/security/login_attempts.php. */
    public static function queryStatement2(mysqli $connection, $query)
    {
        return $connection->query($query);
    }

    /** Database operation used by admin/security/settings.php. */
    public static function queryStatement3(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by actions/admin/security/unlock-account.php. */
    public static function prepareUsers(mysqli $connection)
    {
        return $connection->prepare(
        'SELECT id, role_id, status, email_verified_at, failed_login_attempts, locked_until
         FROM users
         WHERE id = ?
         FOR UPDATE'
    );
    }

    /** Database operation used by actions/admin/security/unlock-account.php. */
    public static function prepareUsers2(mysqli $connection)
    {
        return $connection->prepare(
        "UPDATE users
         SET status = CASE
                 WHEN status = 'locked' AND role_id = 3 AND email_verified_at IS NULL THEN 'pending'
                 WHEN status = 'locked' THEN 'active'
                 ELSE status
             END,
             failed_login_attempts = 0,
             locked_until = NULL
         WHERE id = ?"
    );
    }

    /** Database operation used by actions/admin/security/update-session-policy.php. */
    public static function prepareSecuritySettings(mysqli $connection)
    {
        return $connection->prepare(
        "UPDATE security_settings
         SET session_timeout_minutes = ?,
             max_login_attempts = ?
         WHERE id = ?"
    );
    }
}
