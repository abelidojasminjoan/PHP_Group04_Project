<?php
require_once (PROJECT_ROOT . '/config/app.php');

if (empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = 'Admin Dashboard';
$userId = (int) $_SESSION['user_id'];

// Verify the current database role before loading any dashboard data.
try {
    $stmt = StorefrontQueries::prepareUsers2($conn);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $adminUser = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} catch (mysqli_sql_exception $error) {
    error_log('Admin dashboard authorization failed: ' . $error->getMessage());
    http_response_code(503);
    exit('The dashboard is temporarily unavailable. Please try again.');
}

if (!$adminUser || strtolower($adminUser['status']) !== 'active') {
    $_SESSION = [];
    session_destroy();
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

$role = strtolower(trim($adminUser['role_name']));
if ($role !== 'admin') {
    header('Location: ' . BASE_URL . ($role === 'staff' ? '/staff/dashboard.php' : '/index.php'));
    exit;
}

$adminFirstName = trim($adminUser['first_name']);
$currentHour = (int) date('H');
$greeting = $currentHour < 12 ? 'Good morning'
    : ($currentHour < 18 ? 'Good afternoon' : 'Good evening');
$currentDate = date('l, F j, Y');
$monthStart = new DateTimeImmutable('first day of this month 00:00:00');
$monthEnd = $monthStart->modify('+1 month');
$monthStartSql = $monthStart->format('Y-m-d H:i:s');
$monthEndSql = $monthEnd->format('Y-m-d H:i:s');

$orderStatusCounts = [
    'pending' => 0,
    'processing' => 0,
    'shipped' => 0,
    'delivered' => 0,
    'cancelled' => 0
];
// Preserve the existing five overview groups while covering every database status.
$orderStatusClasses = [
    'pending' => 'pending',
    'confirmed' => 'processing',
    'preparing' => 'processing',
    'shipping' => 'shipped',
    'delivered' => 'delivered',
    'completed' => 'delivered',
    'cancelled' => 'cancelled'
];
$dashboardError = null;

try {
    $totals = StorefrontQueries::queryUsers($conn)->fetch_assoc();
    $totalCustomers = (int) $totals['customers'];
    $totalProducts = (int) $totals['products'];

    // Revenue covers paid, non-cancelled orders placed in the displayed month.
    // A half-open date range includes the whole month and keeps the date index usable.
    $stmt = StorefrontQueries::prepareOrders2($conn);
    $stmt->bind_param('ss', $monthStartSql, $monthEndSql);
    $stmt->execute();
    $monthly = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $ordersThisMonth = (int) $monthly['orders'];
    $monthlyRevenue = (float) $monthly['revenue'];

    // Count orders awaiting payment once, regardless of payment-attempt history.
    $pendingPayments = (int) StorefrontQueries::queryOrders($conn)->fetch_assoc()['total'];

    // Inventory is held per variant. Include zero stock and each variant's own threshold.
    $lowStockWhere = "p.status <> 'inactive'
        AND pv.stock_quantity <= pv.low_stock_threshold";
    $lowStockCount = (int) StorefrontQueries::queryProductVariants2($conn, $lowStockWhere)->fetch_assoc()['total'];

    $lowStockProducts = StorefrontQueries::queryProductVariants3($conn, $lowStockWhere)->fetch_all(MYSQLI_ASSOC);

    // Use the customer name saved on the order, so later profile edits do not alter it.
    $recentOrders = StorefrontQueries::queryOrders2($conn)->fetch_all(MYSQLI_ASSOC);

    $statuses = StorefrontQueries::queryOrders3($conn);
    foreach ($statuses as $status) {
        $group = $orderStatusClasses[$status['order_status']] ?? null;
        if ($group !== null) {
            $orderStatusCounts[$group] += (int) $status['total'];
        }
    }
} catch (mysqli_sql_exception $error) {
    error_log('Admin dashboard data failed: ' . $error->getMessage());
    http_response_code(503);
    $dashboardError = 'Dashboard data is temporarily unavailable. Please refresh and try again.';
}
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/dashboard.php';
