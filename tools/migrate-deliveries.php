<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Core/bootstrap.php';
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require PROJECT_ROOT . '/config/db.php';

$role = $conn->query("SELECT id, role_name FROM roles WHERE id=4 OR LOWER(role_name)='rider'")->fetch_all(MYSQLI_ASSOC);
foreach ($role as $row) {
    if ((int) $row['id'] !== 4 || strtolower($row['role_name']) !== 'rider') {
        throw new RuntimeException('Role 4 is reserved for Rider. Existing roles were not changed.');
    }
}
$sql = file_get_contents(PROJECT_ROOT . '/database/migrations/20261213_delivery_role.sql');
if ($role) $sql = substr($sql, strpos($sql, 'CREATE TABLE'));
$conn->multi_query($sql);
do { if ($result = $conn->store_result()) $result->free(); } while ($conn->more_results() && $conn->next_result());
echo "Rider role and delivery assignments are ready. Existing accounts and orders were preserved.\n";
