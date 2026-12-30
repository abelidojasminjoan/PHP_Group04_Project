<?php
declare(strict_types=1);
/** SQL access for the Authentication feature. Controllers bind request values; SQL remains here. */
final class AuthenticationQueries
{
    /** Database operation used by account/renew-password.php. */
    public static function prepareUsers(mysqli $connection)
    {
        return $connection->prepare('SELECT password, password_changed_at, created_at FROM users WHERE id = ?');
    }

    /** Database operation used by account/renew-password.php. */
    public static function prepareUsers2(mysqli $connection)
    {
        return $connection->prepare("UPDATE users SET password = ?, password_changed_at = NOW()
                WHERE id = ? AND password = ? AND status = 'active'");
    }

    /** Database operation used by account/setup_2fa_login.php. */
    public static function prepareUsers3(mysqli $connection)
    {
        return $connection->prepare("
        SELECT id, email, totp_enabled_at
        FROM users
        WHERE id = ?
          AND status = 'active'
        LIMIT 1
    ");
    }

    /** Database operation used by account/verify_2fa.php. */
    public static function prepareUsers4(mysqli $connection)
    {
        return $connection->prepare("
        SELECT
            id,
            email,
            role_id,
            totp_secret,
            totp_last_step
        FROM users
        WHERE id = ?
            AND role_id IN (1, 2, 3, 4)
            AND status = 'active'
            AND totp_enabled_at IS NOT NULL
        FOR UPDATE
    ");
    }

    /** Database operation used by account/verify_2fa.php. */
    public static function prepareUsers5(mysqli $connection)
    {
        return $connection->prepare("
                        UPDATE users
                        SET totp_last_step = ?
                        WHERE id = ?
                          AND totp_enabled_at IS NOT NULL
                          AND totp_last_step < ?
                    ");
    }

    /** Database operation used by account/verify_2fa.php. */
    public static function prepareUserTotpRecoveryCodes(mysqli $connection)
    {
        return $connection->prepare("
                    SELECT id, code_hash
                    FROM user_totp_recovery_codes
                    WHERE user_id = ?
                      AND used_at IS NULL
                ");
    }

    /** Database operation used by account/verify_2fa.php. */
    public static function prepareUserTotpRecoveryCodes2(mysqli $connection)
    {
        return $connection->prepare("
                        UPDATE user_totp_recovery_codes
                        SET used_at = NOW()
                        WHERE id = ?
                          AND used_at IS NULL
                    ");
    }

    /** Database operation used by actions/account/confirm_2fa.php. */
    public static function prepareUsers6(mysqli $connection)
    {
        return $connection->prepare("
        UPDATE users
        SET
            totp_secret = ?,
            totp_enabled_at = NOW(),
            totp_last_step = ?
        WHERE id = ?
          AND status = 'active'
          AND totp_enabled_at IS NULL
    ");
    }

    /** Database operation used by actions/account/confirm_2fa.php. */
    public static function prepareUserTotpRecoveryCodes3(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO user_totp_recovery_codes
            (user_id, code_hash)
        VALUES (?, ?)
    ");
    }

    /** Database operation used by actions/account/setup_2fa.php. */
    public static function prepareUsers7(mysqli $connection)
    {
        return $connection->prepare("
        SELECT id
        FROM users
        WHERE id = ?
          AND status = 'active'
          AND totp_enabled_at IS NULL
        LIMIT 1
    ");
    }

    /** Database operation used by actions/admin/security/update-password-policy.php. */
    public static function prepareSecuritySettings(mysqli $connection)
    {
        return $connection->prepare(
        "UPDATE security_settings
         SET password_min_length = ?,
             require_uppercase = ?,
             require_lowercase = ?,
             require_number = ?,
             require_special_character = ?,
             min_uppercase = ?,
             min_lowercase = ?,
             min_number = ?,
             min_special_character = ?,
             password_expiry_days = ?,
             require_otp = ?,
             session_timeout_minutes = ?,
             max_login_attempts = ?
         WHERE id = ?"
    );
    }

    /** Database operation used by actions/auth/activate-account.php. */
    public static function prepareEmailVerificationTokens(mysqli $connection)
    {
        return $connection->prepare(
        'SELECT user_id FROM email_verification_tokens WHERE token_hash = ? LIMIT 1'
    );
    }

    /** Database operation used by actions/auth/activate-account.php. */
    public static function prepareUsers8(mysqli $connection)
    {
        return $connection->prepare(
        'SELECT email, role_id, status, email_verified_at
         FROM users WHERE id = ? LIMIT 1 FOR UPDATE'
    );
    }

    /** Database operation used by actions/auth/activate-account.php. */
    public static function prepareEmailVerificationTokens2(mysqli $connection)
    {
        return $connection->prepare(
        'SELECT id, used_at, (expires_at > NOW()) AS is_valid
         FROM email_verification_tokens
         WHERE token_hash = ? AND user_id = ? LIMIT 1 FOR UPDATE'
    );
    }

    /** Database operation used by actions/auth/activate-account.php. */
    public static function prepareUsers9(mysqli $connection)
    {
        return $connection->prepare("UPDATE users SET status = 'active' WHERE id = ? AND status = 'pending'");
    }

    /** Database operation used by actions/auth/activate-account.php. */
    public static function prepareEmailVerificationTokens3(mysqli $connection)
    {
        return $connection->prepare('UPDATE email_verification_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL');
    }

    /** Database operation used by actions/auth/login.php. */
    public static function prepareLoginAttempts(mysqli $connection)
    {
        return $connection->prepare("
        INSERT INTO login_attempts
            (user_id, email_attempted, ip_address, browser, successful, failure_reason)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    }

    /** Database operation used by actions/auth/login.php. */
    public static function prepareRoles(mysqli $connection)
    {
        return $connection->prepare("
        SELECT
            u.id, u.first_name, u.last_name, u.email, u.password, u.status,
            u.failed_login_attempts, u.locked_until, u.session_version,
            u.role_id, u.totp_enabled_at,
            (SELECT r.role_name FROM roles r WHERE r.id = u.role_id) AS role_name
        FROM users u
        WHERE u.email = ?
        LIMIT 1
        FOR UPDATE
    ");
    }

    /** Database operation used by actions/auth/login.php. */
    public static function prepareUsers10(mysqli $connection)
    {
        return $connection->prepare("UPDATE users SET status = CASE WHEN status = 'active' THEN 'locked' ELSE status END, locked_until = NULL WHERE id = ?");
    }

    /** Database operation used by actions/auth/register.php. */
    public static function prepareUsers11(mysqli $connection)
    {
        return $connection->prepare(
        'SELECT id FROM users WHERE email = ? LIMIT 1'
    );
    }

    /** Database operation used by actions/auth/register.php. */
    public static function prepareUsers12(mysqli $connection)
    {
        return $connection->prepare(
        'INSERT INTO users
            (role_id, first_name, last_name, email, password, status)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    }

    /** Database operation used by actions/auth/register.php. */
    public static function prepareOtpCodes(mysqli $connection)
    {
        return $connection->prepare(
        'INSERT INTO otp_codes
            (user_id, otp_hash, purpose, expires_at)
         VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))'
    );
    }

    /** Database operation used by actions/auth/resend-otp.php. */
    public static function prepareUsers13(mysqli $connection)
    {
        return $connection->prepare(
        'SELECT id, first_name, email, status
         FROM users
         WHERE id = ? AND role_id IN (2, 3, 4)
         LIMIT 1
         FOR UPDATE'
    );
    }

    /** Database operation used by actions/auth/resend-otp.php. */
    public static function prepareOtpCodes2(mysqli $connection)
    {
        return $connection->prepare(
        "SELECT COUNT(*) AS total,
                COALESCE(
                    TIMESTAMPDIFF(
                        SECOND,
                        MAX(created_at),
                        NOW()
                    ),
                    999999
                ) AS seconds_since_last
         FROM otp_codes
         WHERE user_id = ?
           AND purpose = 'email_verification'
           AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)"
    );
    }

    /** Database operation used by actions/auth/resend-otp.php. */
    public static function prepareOtpCodes3(mysqli $connection)
    {
        return $connection->prepare(
        "UPDATE otp_codes
         SET used_at = NOW()
         WHERE user_id = ?
           AND purpose = 'email_verification'
           AND used_at IS NULL"
    );
    }

    /** Database operation used by actions/auth/resend-otp.php. */
    public static function prepareOtpCodes4(mysqli $connection)
    {
        return $connection->prepare(
        'INSERT INTO otp_codes
            (user_id, otp_hash, purpose, expires_at)
         VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))'
    );
    }

    /** Database operation used by actions/auth/session-status.php. */
    public static function prepareUsers14(mysqli $connection)
    {
        return $connection->prepare(
        'SELECT status, failed_login_attempts, locked_until FROM users WHERE id = ? LIMIT 1'
    );
    }

    /** Database operation used by actions/auth/verify-otp.php. */
    public static function prepareUsers15(mysqli $connection)
    {
        return $connection->prepare(
        "SELECT
            id,
            first_name,
            last_name,
            email,
            status
         FROM users
         WHERE id = ? AND role_id IN (2, 3, 4)
         LIMIT 1
         FOR UPDATE"
    );
    }

    /** Database operation used by actions/auth/verify-otp.php. */
    public static function prepareOtpCodes5(mysqli $connection)
    {
        return $connection->prepare(
        "SELECT
            id,
            otp_hash,
            expires_at,
            attempt_count,
            (expires_at > NOW()) AS is_valid
         FROM otp_codes
         WHERE user_id = ?
           AND purpose = ?
           AND used_at IS NULL
         ORDER BY id DESC
         LIMIT 1
         FOR UPDATE"
    );
    }

    /** Database operation used by actions/auth/verify-otp.php. */
    public static function prepareOtpCodes6(mysqli $connection)
    {
        return $connection->prepare(
            "UPDATE otp_codes
             SET attempt_count = attempt_count + 1
             WHERE id = ?"
        );
    }

    /** Database operation used by actions/auth/verify-otp.php. */
    public static function prepareUsers16(mysqli $connection)
    {
        return $connection->prepare(
        "UPDATE users
         SET
            email_verified_at = NOW()
         WHERE id = ?
           AND status = 'pending'"
    );
    }

    /** Database operation used by actions/auth/verify-otp.php. */
    public static function prepareEmailVerificationTokens4(mysqli $connection)
    {
        return $connection->prepare(
        'UPDATE email_verification_tokens
         SET used_at = NOW()
         WHERE user_id = ? AND used_at IS NULL'
    );
    }

    /** Database operation used by actions/auth/verify-otp.php. */
    public static function prepareEmailVerificationTokens5(mysqli $connection)
    {
        return $connection->prepare(
        'INSERT INTO email_verification_tokens (user_id, token_hash, expires_at)
         VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
    );
    }

    /** Database operation used by actions/auth/verify-otp.php. */
    public static function prepareOtpCodes7(mysqli $connection)
    {
        return $connection->prepare(
        "UPDATE otp_codes
         SET used_at = NOW()
         WHERE user_id = ?
           AND purpose = 'email_verification'
           AND used_at IS NULL"
    );
    }
}
