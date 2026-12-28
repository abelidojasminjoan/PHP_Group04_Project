<?php
declare(strict_types=1);
/** SQL access for the Account feature. Controllers bind request values; SQL remains here. */
final class AccountQueries
{
    /** Database operation used by account/addresses.php. */
    public static function prepareUsers(mysqli $connection)
    {
        return $connection->prepare("
    SELECT first_name, last_name, email, phone
    FROM users
    WHERE id = ?
      AND role_id = 3
      AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by account/addresses.php. */
    public static function prepareUserAddresses(mysqli $connection)
    {
        return $connection->prepare("
    SELECT *
    FROM user_addresses
    WHERE user_id = ?
    ORDER BY is_default DESC, created_at ASC, id ASC
");
    }

    /** Database operation used by account/edit_profile.php. */
    public static function prepareUsers2(mysqli $connection)
    {
        return $connection->prepare("
    SELECT
        id,
        first_name,
        last_name,
        email,
        phone,
        gender,
        birth_date,
        profile_photo
    FROM users
    WHERE id = ?
      AND role_id = 3
      AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by account/profile.php. */
    public static function prepareUsers3(mysqli $connection)
    {
        return $connection->prepare("
    SELECT id, first_name, last_name, email, phone,
           gender, birth_date, profile_photo,
           status, created_at
    FROM users
    WHERE id = ?
      AND role_id = 3
      AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by account/security.php. */
    public static function prepareUsers4(mysqli $connection)
    {
        return $connection->prepare("
    SELECT
        id,
        first_name,
        last_name,
        email,
        password
    FROM users
    WHERE id = ?
      AND role_id = 3 AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by account/security.php. */
    public static function prepareUsers5(mysqli $connection)
    {
        return $connection->prepare("
                    UPDATE users SET password = ?, password_changed_at = NOW()
                    WHERE id = ? AND password = ? AND role_id = 3 AND status = 'active'
                ");
    }

    /** Database operation used by account/update_profile.php. */
    public static function prepareUsers6(mysqli $connection)
    {
        return $connection->prepare("
    SELECT id, role_id, first_name, last_name,
           email, phone, status
    FROM users
    WHERE id = ? AND role_id = 3 AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by actions/admin/users/user.php. */
    public static function prepareUsers7(mysqli $connection)
    {
        return $connection->prepare('SELECT role_id, status, failed_login_attempts, locked_until FROM users WHERE id = ?');
    }
}
