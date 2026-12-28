<?php
declare(strict_types=1);
/** SQL access for the Report feature. Controllers bind request values; SQL remains here. */
final class ReportQueries
{
    /** Database operation used by admin/reports/sales_report.php. */
    public static function prepareUsers(mysqli $connection)
    {
        return $connection->prepare("
    SELECT id
    FROM users
    WHERE id = ?
      AND role_id = 1
      AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by admin/reports/sales_report.php. */
    public static function queryStatement(mysqli $connection)
    {
        return $connection->query("SET time_zone = '+08:00'");
    }

    /** Database operation used by admin/reports/sales_report.php. */
    public static function prepareStatement(mysqli $connection, $sql)
    {
        return $connection->prepare($sql);
    }

    /** Database operation used by admin/reports/sales_report.php. */
    public static function prepareInformationSchema(mysqli $connection)
    {
        return $connection->prepare("
        SELECT 1
        FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = ?
        LIMIT 1
    ");
    }

    /** Database operation used by admin/reports/sales_report.php. */
    public static function queryUsers(mysqli $connection)
    {
        return $connection->query("
    SELECT
        COUNT(*) AS total,

        COALESCE(SUM(
            status = 'active'
        ), 0) AS active

    FROM users
    WHERE role_id = 3
");
    }

    /** Database operation used by staff/reports/sales_report.php. */
    public static function prepareUsers2(mysqli $connection)
    {
        return $connection->prepare("
    SELECT id
    FROM users
    WHERE id = ?
      AND role_id = 2
      AND status = 'active'
    LIMIT 1
");
    }

    /** Database operation used by staff/reports/sales_report.php. */
    public static function queryStatement2(mysqli $connection)
    {
        return $connection->query("SET time_zone = '+08:00'");
    }

    /** Database operation used by staff/reports/sales_report.php. */
    public static function prepareStatement2(mysqli $connection, $sql)
    {
        return $connection->prepare($sql);
    }

    /** Database operation used by staff/reports/sales_report.php. */
    public static function prepareInformationSchema2(mysqli $connection)
    {
        return $connection->prepare("
        SELECT 1
        FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = ?
        LIMIT 1
    ");
    }

    /** Database operation used by staff/reports/sales_report.php. */
    public static function queryUsers2(mysqli $connection)
    {
        return $connection->query("
    SELECT
        COUNT(*) AS total,

        COALESCE(SUM(
            status = 'active'
        ), 0) AS active

    FROM users
    WHERE role_id = 3
");
    }
}
