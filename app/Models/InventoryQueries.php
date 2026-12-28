<?php
declare(strict_types=1);
/** SQL access for the Inventory feature. Controllers bind request values; SQL remains here. */
final class InventoryQueries
{
    /** Database operation used by admin/inventory/inventory.php. */
    public static function queryStatement(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by staff/inventory/inventory.php. */
    public static function queryStatement2(mysqli $connection, $sql)
    {
        return $connection->query($sql);
    }

    /** Database operation used by staff/inventory/inventory.php. */
    public static function queryStatement3(mysqli $connection, $categorySql)
    {
        return $connection->query($categorySql);
    }
}
