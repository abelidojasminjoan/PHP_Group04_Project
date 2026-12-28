<?php
declare(strict_types=1);

/* ==========================================
   PUREVIA - ADMIN SALES REPORT
   File: admin/reports/sales_report.php
========================================== */

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');


/* ==========================================
   PUREVIA STAFF AUTHENTICATION
   Only active staff accounts are allowed.
========================================== */

$staffId = (int) ($_SESSION['user_id'] ?? 0);

if ($staffId < 1) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$auth = ReportQueries::prepareUsers2($conn);

$auth->bind_param('i', $staffId);
$auth->execute();

$isStaff = (bool) $auth->get_result()->fetch_assoc();

$auth->close();

if (!$isStaff) {
    http_response_code(403);
    exit('Staff access required.');
}


header('Cache-Control: private, no-store');

$conn->set_charset('utf8mb4');
ReportQueries::queryStatement2($conn);

/* ==========================================
   HELPER FUNCTIONS
========================================== */

function srEsc(mixed $value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function srPeso(mixed $value): string
{
    return '₱' . number_format((float) $value, 2);
}

function srRows(
    mysqli $db,
    string $sql,
    string $start,
    string $end
): array {
    $stmt = ReportQueries::prepareStatement2($db, $sql);

    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();

    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $rows;
}

function srTableExists(
    mysqli $db,
    string $tableName
): bool {
    $stmt = ReportQueries::prepareInformationSchema2($db);

    $stmt->bind_param('s', $tableName);
    $stmt->execute();

    $exists = (bool) $stmt->get_result()->fetch_row();

    $stmt->close();

    return $exists;
}

function srCsvValue(mixed $value): string
{
    $text = (string) ($value ?? '');

    // Prevent spreadsheet formula injection.
    return preg_match('/^[\s\x00-\x1F]*[=+\-@]/u', $text)
        ? "'" . $text
        : $text;
}


/* ==========================================
   PUREVIA SALES REPORT
   WEEKLY / MONTHLY / YEARLY / CUSTOM FILTER
========================================== */

date_default_timezone_set('Asia/Manila');

$today = new DateTimeImmutable('today');

/*
 * Support the old ?month= and ?from=&to=
 * links as well as the new filter.
 */
$range = $_GET['range'] ?? (
    isset($_GET['month'])
        ? 'monthly'
        : (
            isset($_GET['from'], $_GET['to'])
                ? 'custom'
                : 'monthly'
        )
);

$allowedRanges = [
    'weekly',
    'monthly',
    'yearly',
    'custom'
];

if (
    !is_string($range) ||
    !in_array($range, $allowedRanges, true)
) {
    http_response_code(422);
    exit('Invalid report period.');
}

/* ==========================================
   DATE VALIDATION HELPER
========================================== */

$readDate = static function (
    mixed $value
): DateTimeImmutable {

    if (!is_string($value)) {
        http_response_code(422);
        exit('Invalid report date.');
    }

    $date = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $value
    );

    if (
        !$date ||
        $date->format('Y-m-d') !== $value
    ) {
        http_response_code(422);
        exit('Use dates in YYYY-MM-DD format.');
    }

    return $date;
};

/* ==========================================
   FILTER INPUT VALUES
========================================== */

$weekDate = $_GET['week_date']
    ?? $today->format('Y-m-d');

$month = $_GET['month']
    ?? $today->format('Y-m');

$year = $_GET['year']
    ?? $today->format('Y');

$customFrom = $_GET['from']
    ?? $today->format('Y-m-01');

$customTo = $_GET['to']
    ?? $today->format('Y-m-t');

/* ==========================================
   RESOLVE REPORT DATES
========================================== */

switch ($range) {

    case 'weekly':

        $anchor = $readDate($weekDate);

        // Monday through Sunday.
        $startDate = $anchor->modify(
            'monday this week'
        );

        $endDate = $startDate->modify(
            '+6 days'
        );

        break;

    case 'monthly':

        if (
            !is_string($month) ||
            !preg_match(
                '/^\d{4}-(0[1-9]|1[0-2])$/D',
                $month
            )
        ) {
            http_response_code(422);
            exit('Invalid report month.');
        }

        $startDate = $readDate(
            $month . '-01'
        );

        $endDate = $startDate->modify(
            'last day of this month'
        );

        break;

    case 'yearly':

        if (
            !is_string($year) ||
            !preg_match('/^\d{4}$/D', $year) ||
            (int) $year < 1
        ) {
            http_response_code(422);
            exit('Invalid report year.');
        }

        $startDate = $readDate(
            $year . '-01-01'
        );

        $endDate = $readDate(
            $year . '-12-31'
        );

        break;

    case 'custom':

        $startDate = $readDate(
            $customFrom
        );

        $endDate = $readDate(
            $customTo
        );

        break;

    default:
        http_response_code(422);
        exit('Invalid report period.');
}

/* ==========================================
   FINAL DATES USED IN SQL
========================================== */

$from = $startDate->format('Y-m-d');

$to = $endDate->format('Y-m-d');

if ($from > $to) {
    http_response_code(422);
    exit('Start date must not exceed end date.');
}

/*
 * Exclusive end date ensures the entire
 * last selected day is included.
 */
$end = $endDate
    ->modify('+1 day')
    ->format('Y-m-d');

/* ==========================================
   LABELS FOR THE FILTER UI
========================================== */

$rangeLabels = [
    'weekly'  => 'Weekly',
    'monthly' => 'Monthly',
    'yearly'  => 'Yearly',
    'custom'  => 'Custom Date Range'
];



/* ==========================================
   CHECK AVAILABLE RETURN TABLES
========================================== */

$hasRefunds = srTableExists($conn, 'refunds');

$hasReturns = srTableExists(
    $conn,
    'order_return_requests'
);

$hasReturnItems = srTableExists(
    $conn,
    'order_return_items'
);

/* ==========================================
   REFUND SQL
========================================== */

$refundJoin = $hasRefunds ? "
    LEFT JOIN (
        SELECT
            order_id,
            SUM(amount) AS amount
        FROM refunds
        GROUP BY order_id
    ) rf
        ON rf.order_id = o.id
" : '';

$refundAmount = $hasRefunds
    ? 'COALESCE(rf.amount, 0)'
    : '0';

/* ==========================================
   SALES SUMMARY
========================================== */

$overview = srRows($conn, "
    SELECT
        COUNT(*) AS total_orders,

        COALESCE(SUM(
            o.order_status = 'cancelled'
        ), 0) AS cancelled_orders,

        COALESCE(SUM(
            o.order_status IN (
                'delivered',
                'completed',
                'returned'
            )
        ), 0) AS delivered_orders,

        COALESCE(SUM(
            COALESCE(pay.gross_paid, 0)
        ), 0) AS gross_paid,

        COALESCE(SUM(
            $refundAmount
        ), 0) AS refunds_paid,

        COALESCE(SUM(
            COALESCE(pay.gross_paid, 0)
            - $refundAmount
        ), 0) AS net_paid,

        COALESCE(SUM(
            COALESCE(pay.gross_paid, 0) > 0
        ), 0) AS paid_orders,

        COALESCE(SUM(
            CASE
                WHEN o.payment_status = 'pending'
                 AND o.order_status <> 'cancelled'
                THEN o.total_amount
                ELSE 0
            END
        ), 0) AS pending_value

    FROM orders o

    LEFT JOIN (
        SELECT
            order_id,
            SUM(amount) AS gross_paid
        FROM payments
        WHERE payment_status IN ('paid', 'refunded')
        GROUP BY order_id
    ) pay
        ON pay.order_id = o.id

    $refundJoin

    WHERE o.created_at >= ?
      AND o.created_at < ?
", $from, $end)[0];

$totalOrders = (int) $overview['total_orders'];
$paidOrders = (int) $overview['paid_orders'];

$averageNetOrder = $paidOrders > 0
    ? (float) $overview['net_paid'] / $paidOrders
    : 0;

$notCancelled = $totalOrders
    - (int) $overview['cancelled_orders'];

$deliveryRate = $notCancelled > 0
    ? 100 * (int) $overview['delivered_orders']
        / $notCancelled
    : 0;

/* ==========================================
   ORDER STATUS BREAKDOWN
   ALL EIGHT STATUSES
========================================== */

$statusRows = srRows($conn, "
    SELECT
        order_status,
        COUNT(*) AS total
    FROM orders
    WHERE created_at >= ?
      AND created_at < ?
    GROUP BY order_status
", $from, $end);

$orderStatuses = [
    'pending'   => 0,
    'confirmed' => 0,
    'preparing' => 0,
    'shipping'  => 0,
    'delivered' => 0,
    'completed' => 0,
    'cancelled' => 0,
    'returned'  => 0
];

foreach ($statusRows as $row) {
    $status = strtolower(
        (string) $row['order_status']
    );

    if (array_key_exists($status, $orderStatuses)) {
        $orderStatuses[$status] = (int) $row['total'];
    }
}

$statusLabels = [
    'pending'   => 'Pending',
    'confirmed' => 'Confirmed',
    'preparing' => 'Preparing',
    'shipping'  => 'Shipping',
    'delivered' => 'Delivered',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
    'returned'  => 'Returned'
];

/* ==========================================
   RETURN AND REPLACEMENT STATISTICS
========================================== */

$returnRows = $hasReturns
    ? srRows($conn, "
        SELECT
            resolution,
            status,
            COUNT(*) AS total
        FROM order_return_requests
        WHERE created_at >= ?
          AND created_at < ?
        GROUP BY resolution, status
        ORDER BY resolution, status
    ", $from, $end)
    : [];

$returnCount = 0;
$refundRequests = 0;
$replacementRequests = 0;

foreach ($returnRows as $row) {
    $count = (int) $row['total'];

    $returnCount += $count;

    if ($row['resolution'] === 'refund') {
        $refundRequests += $count;
    }

    if ($row['resolution'] === 'replacement') {
        $replacementRequests += $count;
    }
}

/* ==========================================
   REFUNDED PRODUCT CALCULATIONS
========================================== */

$hasItemRefunds = (
    $hasRefunds &&
    $hasReturns &&
    $hasReturnItems
);

/*
   Aggregate return quantities before joining.
   This avoids multiplying order-item revenue
   when several return records exist.
*/

$deductJoin = $hasItemRefunds ? "
    LEFT JOIN (
        SELECT
            ri.order_item_id,
            SUM(ri.quantity) AS refunded_qty
        FROM order_return_items ri
        INNER JOIN order_return_requests rr
            ON rr.id = ri.return_request_id
           AND rr.resolution = 'refund'
        INNER JOIN refunds rf
            ON rf.return_request_id = rr.id
        GROUP BY ri.order_item_id
    ) returned_items
        ON returned_items.order_item_id = oi.id
" : '';

$qtyDeduction = $hasItemRefunds
    ? 'LEAST(oi.quantity, COALESCE(returned_items.refunded_qty, 0))'
    : '0';

$itemNet = "
    oi.subtotal -
    (($qtyDeduction) * oi.unit_price)
";

$itemUnits = "
    oi.quantity - ($qtyDeduction)
";

/* ==========================================
   TOP PRODUCTS
========================================== */

$topProducts = srRows($conn, "
    SELECT
        oi.product_name,

        SUM($itemUnits) AS units,

        SUM($itemNet) AS revenue

    FROM order_items oi

    INNER JOIN orders o
        ON o.id = oi.order_id

    INNER JOIN (
        SELECT DISTINCT order_id
        FROM payments
        WHERE payment_status IN ('paid', 'refunded')
    ) paid
        ON paid.order_id = o.id

    $deductJoin

    WHERE o.created_at >= ?
      AND o.created_at < ?

    GROUP BY
        oi.product_id,
        oi.product_name

    HAVING units > 0

    ORDER BY revenue DESC, units DESC

    LIMIT 5
", $from, $end);

/* ==========================================
   CATEGORY REVENUE
========================================== */

$categoryRows = srRows($conn, "
    SELECT
        COALESCE(
            c.category_name,
            'Uncategorized'
        ) AS category,

        SUM($itemNet) AS revenue

    FROM order_items oi

    INNER JOIN orders o
        ON o.id = oi.order_id

    INNER JOIN (
        SELECT DISTINCT order_id
        FROM payments
        WHERE payment_status IN ('paid', 'refunded')
    ) paid
        ON paid.order_id = o.id

    LEFT JOIN products p
        ON p.id = oi.product_id

    LEFT JOIN categories c
        ON c.id = p.category_id

    $deductJoin

    WHERE o.created_at >= ?
      AND o.created_at < ?

    GROUP BY c.id, c.category_name

    ORDER BY revenue DESC
", $from, $end);

$maxCategory = max(array_merge(
    [0.0],
    array_map(
        static fn(array $row): float =>
            (float) $row['revenue'],
        $categoryRows
    )
));

/* ==========================================
   CUSTOMER BREAKDOWN
========================================== */

$customers = ReportQueries::queryUsers2($conn)->fetch_assoc();

$buyers = srRows($conn, "
    SELECT
        COUNT(DISTINCT user_id) AS total
    FROM orders
    WHERE created_at >= ?
      AND created_at < ?
", $from, $end)[0]['total'];


/* ==========================================
   PUREVIA COMPLETE CSV REPORT
========================================== */

if (($_GET['export'] ?? '') === 'csv') {

    require_once (PROJECT_ROOT . '/app/Services/SalesDetailedCsv.php');

    $exportStatus = $_GET['order_status'] ?? 'all';

    $allowedStatuses = array_merge(
        ['all'],
        array_keys($statusLabels)
    );

    if (
        !is_string($exportStatus) ||
        !in_array($exportStatus, $allowedStatuses, true)
    ) {
        http_response_code(422);
        exit('Invalid order status filter.');
    }

    header('Content-Type: text/csv; charset=UTF-8');

    header(
        'Content-Disposition: attachment; filename="' .
        'purevia-complete-sales-' .
        $from . '-to-' . $to . '.csv"'
    );

    header('Cache-Control: private, no-store');
    header('X-Content-Type-Options: nosniff');

    $out = fopen('php://output', 'w');

    if ($out === false) {
        exit('Unable to export report.');
    }

    fwrite($out, "\xEF\xBB\xBF");

    $writeCsv = static function (array $values) use ($out): void {
        fputcsv(
            $out,
            array_map('srCsvValue', $values)
        );
    };

    /* ======================================
       1. GENERAL SALES SUMMARY
    ====================================== */

    $writeCsv([
        'PUREVIA SALES REPORT',
        'From',
        $from,
        'To',
        $to
    ]);

    $writeCsv([]);
    $writeCsv(['GENERAL SALES SUMMARY', 'VALUE']);

    $summaryRows = [
        ['Orders Placed', $totalOrders],
        ['Gross Collected (PHP)', $overview['gross_paid']],
        ['Completed Refunds (PHP)', $overview['refunds_paid']],
        ['Net Collected (PHP)', $overview['net_paid']],
        ['Pending Payment Value (PHP)', $overview['pending_value']],
        ['Return Requests', $returnCount],
        ['Refund Requests', $refundRequests],
        ['Replacement Requests', $replacementRequests],
        ['Registered Customers (All Time)', $customers['total']],
        ['Active Customers (All Time)', $customers['active']],
        ['Customers Who Ordered (Period)', $buyers]
    ];

    foreach ($summaryRows as $row) {
        $writeCsv($row);
    }

    /* ======================================
       2. ORDER STATUS SUMMARY
    ====================================== */

    $writeCsv([]);
    $writeCsv(['ORDER STATUS SUMMARY']);
    $writeCsv(['Order Status', 'Count', 'Percentage']);

    foreach ($orderStatuses as $status => $count) {

        $percent = $totalOrders > 0
            ? (100 * $count / $totalOrders)
            : 0;

        $writeCsv([
            $statusLabels[$status],
            $count,
            number_format($percent, 2, '.', '') . '%'
        ]);
    }

    /* ======================================
       3. RETURN AND REPLACEMENT SUMMARY
    ====================================== */

    $writeCsv([]);
    $writeCsv(['RETURN AND REPLACEMENT SUMMARY']);
    $writeCsv(['Resolution', 'Status', 'Count']);

    foreach ($returnRows as $row) {
        $writeCsv([
            $row['resolution'],
            $row['status'],
            $row['total']
        ]);
    }

  
/* ======================================
   4. ORGANIZED CUSTOMER SALES TABLES
====================================== */

/*
 * Capture the detailed CSV rows from the
 * existing service, then organize them
 * into smaller tables.
 *
 * The database queries remain unchanged.
 */

$detailHeaders = [];
$detailRows = [];

$captureCsv = static function (array $values) use (
    &$detailHeaders,
    &$detailRows
): void {

    if ($detailHeaders === []) {
        $detailHeaders = $values;
        return;
    }

    $detailRows[] = $values;
};


pureviaWriteDetailedSalesRows(
    $conn,
    $from,
    $end,
    $exportStatus,
    false,
    $hasRefunds,
    $captureCsv
);


/*
 * Read fields using their header names,
 * rather than relying on column numbers.
 */

$columnIndex = array_flip($detailHeaders);

$get = static function (
    array $row,
    string $column
) use ($columnIndex): string {

    if (!isset($columnIndex[$column])) {
        return '';
    }

    return (string) (
        $row[$columnIndex[$column]] ?? ''
    );
};

/*
 * Verify that the service returned the
 * expected detailed CSV structure.
 */

foreach ([
    'Order Number',
    'Order Date (Asia/Manila)',
    'Customer Name',
    'Product Purchased',
    'Order Status (Current)'
] as $requiredColumn) {

    if (!isset($columnIndex[$requiredColumn])) {
        throw new RuntimeException(
            'Detailed CSV column missing: ' .
            $requiredColumn
        );
    }
}

/*
 * Collect unique orders.
 *
 * Purchased items remain separate rows,
 * but customer/order information only
 * appears once in the other sections.
 */

$uniqueOrders = [];

foreach ($detailRows as $row) {

    $orderNumber = $get($row, 'Order Number');

    if (!isset($uniqueOrders[$orderNumber])) {
        $uniqueOrders[$orderNumber] = $row;
    }
}

/* ======================================
   4. CUSTOMER ORDER INFORMATION
====================================== */

$writeCsv([]);
$writeCsv(['CUSTOMER ORDER INFORMATION']);

$writeCsv([
    'Order Number',
    'Order Date',
    'Customer Name',
    'Customer Email',
    'Customer Phone',
    'Order Status'
]);

foreach ($uniqueOrders as $row) {

    $writeCsv([
        $get($row, 'Order Number'),
        $get($row, 'Order Date (Asia/Manila)'),
        $get($row, 'Customer Name'),
        $get($row, 'Customer Email'),
        $get($row, 'Customer Phone'),
        $get($row, 'Order Status (Current)')
    ]);
}

/* ======================================
   5. PURCHASED PRODUCTS
====================================== */

$writeCsv([]);
$writeCsv(['PURCHASED PRODUCTS']);

$writeCsv([
    'Order Number',
    'Product Purchased',
    'Category',
    'Variant / Size',
    'Quantity',
    'Unit Price (PHP)',
    'Item Subtotal (PHP)'
]);

foreach ($detailRows as $row) {

    $writeCsv([
        $get($row, 'Order Number'),
        $get($row, 'Product Purchased'),
        $get($row, 'Product Category'),
        $get($row, 'Variant / Size'),
        $get($row, 'Quantity'),
        $get($row, 'Unit Price (PHP)'),
        $get($row, 'Item Subtotal (PHP)')
    ]);
}

/* ======================================
   6. PAYMENT DETAILS
====================================== */

$writeCsv([]);
$writeCsv(['PAYMENT DETAILS']);

$writeCsv([
    'Order Number',
    'Payment Method',
    'Payment Status',
    'Order Total (PHP)',
    'Gross Paid (PHP)',
    'Refunded (PHP)',
    'Net Paid (PHP)'
]);

foreach ($uniqueOrders as $row) {

    $writeCsv([
        $get($row, 'Order Number'),
        $get($row, 'Payment Method(s)'),
        $get($row, 'Payment Status (Current)'),
        $get($row, 'Order Total (PHP - repeated)'),
        $get($row, 'Gross Paid (PHP - repeated)'),
        $get($row, 'Refunded (PHP - repeated)'),
        $get($row, 'Net Paid (PHP - repeated)')
    ]);
}

/* ======================================
   7. PAYMENT REFERENCES
====================================== */

$writeCsv([]);
$writeCsv(['PAYMENT REFERENCES']);

$writeCsv([
    'Order Number',
    'Payment Reference',
    'Payment Verified At'
]);

foreach ($uniqueOrders as $row) {

    $writeCsv([
        $get($row, 'Order Number'),
        $get($row, 'Payment Reference'),
        $get($row, 'Payment Verified At')
    ]);
}

/* ======================================
   8. DELIVERY INFORMATION
====================================== */

$writeCsv([]);
$writeCsv(['DELIVERY INFORMATION']);

$writeCsv([
    'Order Number',
    'Recipient Name',
    'Delivery Phone',
    'Full Delivery Address'
]);

foreach ($uniqueOrders as $row) {

    $writeCsv([
        $get($row, 'Order Number'),
        $get($row, 'Recipient Name'),
        $get($row, 'Delivery Phone'),
        $get($row, 'Full Delivery Address')
    ]);
}

// ==========================================
// FINISH CSV EXPORT
// ==========================================

fclose($out);
exit;

}


/* ==========================================
   CSV EXPORT: CURRENT APPLIED DATE RANGE
========================================== */

$csvUrl = '?' . http_build_query([
    'range'  => 'custom',
    'from'   => $from,
    'to'     => $to,
    'export' => 'csv'
]);

?>
<?php
require PROJECT_ROOT . '/app/Views/staff/reports/sales_report.php';
