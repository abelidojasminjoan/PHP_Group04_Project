<?php
// Template inputs supplied by the controller or parent component.
/** @var mixed $from */
/** @var mixed $to */
/** @var array<array-key, mixed> $statusLabels */
/** @var array<array-key, mixed> $rangeLabels */
/** @var mixed $range */
/** @var mixed $weekDate */
/** @var mixed $month */
/** @var mixed $year */
/** @var mixed $customFrom */
/** @var mixed $customTo */
/** @var mixed $overview */
/** @var int $totalOrders */
/** @var mixed $averageNetOrder */
/** @var mixed $deliveryRate */
/** @var int $returnCount */
/** @var int $refundRequests */
/** @var int $replacementRequests */
/** @var mixed $hasRefunds */
/** @var mixed $topProducts */
/** @var mixed $categoryRows */
/** @var int|float $maxCategory */
/** @var array<array-key, mixed> $orderStatuses */
/** @var mixed $returnRows */
/** @var array<string, mixed>|null $customers */
/** @var mixed $buyers */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Sales Reports | PureVia Staff</title>

    <!-- GOOGLE FONT -->

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    >

    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    
<!-- SHARED SIDEBAR CSS -->

<link
    rel="stylesheet"
    href="<?= srEsc(BASE_URL) ?>/assets/css/sidemenu.css"
>

<!-- SALES REPORT CSS -->

<link
    rel="stylesheet"
    href="<?= srEsc(BASE_URL) ?>/assets/css/sales_report.css?v=3"
>


    <!-- RESPONSIVE CSS -->

    <link
        rel="stylesheet"
        href="<?= srEsc(BASE_URL) ?>/assets/css/responsive.css"
    >

</head>

<body>

    <!-- ======================================
         PUREVIA ADMIN SIDEBAR
    ======================================= -->

    <?php include (PROJECT_ROOT . '/app/Controllers/partials/sidemenu.php'); ?>

    <!-- ======================================
         ADMIN LAYOUT
    ======================================= -->

    <div class="admin-layout">

        <!-- TOPBAR -->

        <header class="admin-topbar">

            <p class="admin-topbar-title">
                Sales Reports
            </p>

        </header>

        <!-- MAIN CONTENT -->

        <main class="sales-main">

            <!-- ==================================
                 PAGE HEADER
            =================================== -->

           
<!-- ==========================================
     SALES REPORT HEADER
========================================== -->

<section class="sales-page-header">

    <div class="sales-heading">

        <h1>Sales Reports</h1>

        <p>
            Sales Report &middot;
            <?= date('F j, Y', strtotime($from)) ?>
            to
            <?= date('F j, Y', strtotime($to)) ?>
        </p>

    </div>

</section>


<!-- ==========================================
     EXPORT SALES REPORT PANEL
========================================== -->

<section
    class="sales-csv-panel"
    aria-labelledby="salesCsvTitle"
>

    <div class="sales-csv-panel-header">

        <div class="sales-csv-panel-heading">

            <div class="sales-csv-panel-icon">
                <i class="fa-solid fa-file-csv"
                   aria-hidden="true"></i>
            </div>

            <div>
                <h2 id="salesCsvTitle">
                    Export Sales Report
                </h2>

               <p>
    Download detailed customer purchases,
    payment records, order statuses,
    and delivery information.
</p>
            </div>

        </div>

        <span class="sales-csv-period">
            <i class="fa-regular fa-calendar"></i>

            <?= srEsc($from) ?>
            &mdash;
            <?= srEsc($to) ?>
        </span>

    </div>

    <form
        method="GET"
        class="sales-csv-options"
        aria-label="Export complete sales report"
    >

        <!-- APPLIED REPORT DATES -->

        <input
            type="hidden"
            name="range"
            value="custom"
        >

        <input
            type="hidden"
            name="from"
            value="<?= srEsc($from) ?>"
        >

        <input
            type="hidden"
            name="to"
            value="<?= srEsc($to) ?>"
        >

        <input
            type="hidden"
            name="export"
            value="csv"
        >

        <!-- ORDER STATUS -->

        <div class="sales-csv-field">

            <label for="csvOrderStatus">
                Order Status
            </label>

            <select
                id="csvOrderStatus"
                name="order_status"
            >
                <option value="all">
                    All Statuses
                </option>

                <?php foreach ($statusLabels as $value => $label): ?>

                    <option value="<?= srEsc($value) ?>">
                        <?= srEsc($label) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        
        <!-- EXPORT BUTTON -->

        <button
            type="submit"
            class="sales-add-btn sales-csv-download"
            id="exportCsv"
        >
            <i class="fa-solid fa-download"
               aria-hidden="true"></i>

            Export Complete CSV
        </button>

    </form>

</section>

            
<!-- ==========================================
     SALES REPORT DATE FILTER
========================================== -->

<section
    class="sales-panel sales-period-panel"
    aria-labelledby="salesPeriodTitle"
>

    <div class="sales-period-heading">

        <div class="sales-period-heading-text">

            <span class="sales-period-eyebrow">
                REPORT PERIOD
            </span>

            <h2 id="salesPeriodTitle">
                Choose Your Reporting Dates
            </h2>

            <p>
                Generate sales reports by week, month,
                year, or custom date range.
            </p>

        </div>

        <span class="sales-current-period">

            <i class="fa-regular fa-calendar-check"></i>

            <?= srEsc($from) ?>
            &mdash;
            <?= srEsc($to) ?>

        </span>

    </div>

    <form
        method="GET"
        id="salesPeriodForm"
        class="sales-period-form"
    >

        <fieldset class="sales-period-types">

            <legend>
                Select Report Type
            </legend>

            <?php foreach ($rangeLabels as $value => $label): ?>

                <label class="sales-period-choice">

                    <input
                        type="radio"
                        name="range"
                        value="<?= srEsc($value) ?>"
                        <?= $range === $value ? 'checked' : '' ?>
                    >

                    <span><?= srEsc($label) ?></span>

                </label>

            <?php endforeach; ?>

        </fieldset>

        <div class="sales-period-controls">

            <!-- WEEKLY -->

            <div
                class="sales-period-input"
                data-period="weekly"
                <?= $range !== 'weekly' ? 'hidden' : '' ?>
            >

                <label for="weekDate">
                    Select Date Within the Week
                </label>

                <input
                    type="date"
                    id="weekDate"
                    name="week_date"
                    value="<?= srEsc($weekDate) ?>"
                    <?= $range === 'weekly' ? 'required' : 'disabled' ?>
                >

                <small>
                    Monday to Sunday
                </small>

            </div>

            <!-- MONTHLY -->

            <div
                class="sales-period-input"
                data-period="monthly"
                <?= $range !== 'monthly' ? 'hidden' : '' ?>
            >

                <label for="reportMonth">
                    Select Month
                </label>

                <input
                    type="month"
                    id="reportMonth"
                    name="month"
                    value="<?= srEsc($month) ?>"
                    <?= $range === 'monthly' ? 'required' : 'disabled' ?>
                >

            </div>

            <!-- YEARLY -->

            <div
                class="sales-period-input"
                data-period="yearly"
                <?= $range !== 'yearly' ? 'hidden' : '' ?>
            >

                <label for="reportYear">
                    Select Year
                </label>

                <input
                    type="number"
                    id="reportYear"
                    name="year"
                    min="1"
                    max="9999"
                    step="1"
                    value="<?= srEsc($year) ?>"
                    <?= $range === 'yearly' ? 'required' : 'disabled' ?>
                >

            </div>

            <!-- CUSTOM DATE RANGE -->

            <div
                class="sales-period-custom"
                data-period="custom"
                <?= $range !== 'custom' ? 'hidden' : '' ?>
            >

                <div class="sales-period-input">

                    <label for="from">
                        From Date
                    </label>

                    <input
                        type="date"
                        id="from"
                        name="from"
                        value="<?= srEsc($customFrom) ?>"
                        <?= $range === 'custom' ? 'required' : 'disabled' ?>
                    >

                </div>

                <div class="sales-period-input">

                    <label for="to">
                        To Date
                    </label>

                    <input
                        type="date"
                        id="to"
                        name="to"
                        value="<?= srEsc($customTo) ?>"
                        <?= $range === 'custom' ? 'required' : 'disabled' ?>
                    >

                </div>

            </div>

            <button
                type="submit"
                class="sales-filter-btn sales-period-apply"
            >
                <i class="fa-solid fa-filter"></i>
                Apply Filter
            </button>

        </div>

    </form>

</section>


            <!-- ==================================
                 MAIN SALES SUMMARY
            =================================== -->

            <section class="sales-summary-grid">

                <!-- NET REVENUE -->

                <article class="sales-summary-card revenue">

                    <div class="sales-summary-icon">
                        <i class="fa-solid fa-peso-sign"></i>
                    </div>

                    <strong>
                        <?= srPeso($overview['net_paid']) ?>
                    </strong>

                    <span>
                        Net Collected Revenue
                    </span>

                </article>

                <!-- ORDERS PLACED -->

                <article class="sales-summary-card orders">

                    <div class="sales-summary-icon">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>

                    <strong>
                        <?= number_format($totalOrders) ?>
                    </strong>

                    <span>
                        Orders Placed
                    </span>

                </article>

                <!-- AVERAGE NET ORDER -->

                <article class="sales-summary-card average">

                    <div class="sales-summary-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                    <strong>
                        <?= srPeso($averageNetOrder) ?>
                    </strong>

                    <span>Average Net per Paid Order</span>

                </article>

                <!-- DELIVERY RATE -->

                <article class="sales-summary-card delivery">

                    <div class="sales-summary-icon">
                        <i class="fa-solid fa-truck"></i>
                    </div>

                    <strong>
                        <?= number_format($deliveryRate, 1) ?>%
                    </strong>

                    <span>
                        Delivered
                    </span>

                </article>

            </section>

            <!-- ==================================
                 PAYMENT AND RETURNS SUMMARY
            =================================== -->

            <section class="sales-mini-grid">

                <article class="sales-mini-card">

                    <strong>
                        <?= srPeso($overview['gross_paid']) ?>
                    </strong>

                    <span>Gross Collected</span>

                </article>

                <article class="sales-mini-card">

                    <strong>
                        <?= srPeso($overview['refunds_paid']) ?>
                    </strong>

                    <span>Completed Refunds</span>

                </article>

                <article class="sales-mini-card">

                    <strong>
                        <?= srPeso($overview['pending_value']) ?>
                    </strong>

                    <span>Pending Payment Value</span>

                </article>

                <article class="sales-mini-card">

                    <strong>
                        <?= number_format($returnCount) ?>
                    </strong>

                    <span>Return Requests</span>

                </article>

                <article class="sales-mini-card">

                    <strong>
                        <?= number_format($refundRequests) ?>
                    </strong>

                    <span>Refund Requests</span>

                </article>

                <article class="sales-mini-card">

                    <strong>
                        <?= number_format($replacementRequests) ?>
                    </strong>

                    <span>Replacement Requests</span>

                </article>

            </section>

            <!-- REFUND NOTICE -->

            <?php if (!$hasRefunds): ?>

                <p class="sales-note">
                    No refunds table is available yet.
                    Refund deductions will remain zero until
                    completed refunds are recorded.
                </p>

            <?php endif; ?>

            <!-- ==================================
                 TOP PRODUCTS AND CATEGORIES
            =================================== -->

            <div class="sales-report-grid">

                <!-- TOP PRODUCTS -->

                <section class="sales-panel">

                    <div class="sales-panel-header">

                        <h2>
                            <i class="fa-solid fa-trophy"></i>
                            Top Products (Net Paid Items)
                        </h2>

                    </div>

                    <?php if (!$topProducts): ?>

                        <div class="sales-empty-state">

                            <i class="fa-solid fa-box-open"></i>

                            <p>
                                No paid product sales in this period.
                            </p>

                        </div>

                    <?php else: ?>

                        <div class="top-products-list">

                            <?php foreach ($topProducts as $i => $product): ?>

                                <div class="top-product-item">

                                    <div class="top-product-left">

                                        <span class="top-product-rank">
                                            <?= $i + 1 ?>.
                                        </span>

                                        <span class="top-product-thumb">
                                            <i class="fa-solid fa-box"></i>
                                        </span>

                                        <div class="top-product-info">

                                            <h3>
                                                <?= srEsc(
                                                    $product['product_name']
                                                ) ?>
                                            </h3>

                                            <p>
                                                <?= (int) $product['units'] ?>
                                                units
                                            </p>

                                        </div>

                                    </div>

                                    <strong class="top-product-revenue">
                                        <?= srPeso($product['revenue']) ?>
                                    </strong>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </section>

                <!-- REVENUE BY CATEGORY -->

                <section class="sales-panel">

                    <div class="sales-panel-header">

                        <h2>
                            <i class="fa-solid fa-chart-column"></i>
                            Product Revenue by Category
                        </h2>

                    </div>

                    <?php if (!$categoryRows): ?>

                        <div class="sales-empty-state">

                            <i class="fa-solid fa-chart-column"></i>

                            <p>
                                No paid category sales in this period.
                            </p>

                        </div>

                    <?php else: ?>

                        <div class="category-revenue-list">

                            <?php foreach ($categoryRows as $category): ?>

                                <?php
                                $barWidth = $maxCategory > 0
                                    ? max(
                                        0,
                                        100 * (float) $category['revenue']
                                            / $maxCategory
                                    )
                                    : 0;
                                ?>

                                <div class="category-row">

                                    <div class="category-row-top">

                                        <span>
                                            <?= srEsc($category['category']) ?>
                                        </span>

                                        <strong>
                                            <?= srPeso($category['revenue']) ?>
                                        </strong>

                                    </div>

                                    <div class="category-bar">

                                        <div
                                            class="category-bar-fill"
                                            data-width="<?= number_format(
                                                min(100, $barWidth),
                                                1,
                                                '.',
                                                ''
                                            ) ?>"
                                        ></div>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </section>

            </div>

            <!-- ==================================
                 ORDER STATUS BREAKDOWN
                 ALL EIGHT STATUSES
            =================================== -->

            <section class="sales-panel status-panel">

                <div class="sales-panel-header">

                    <h2>
                        Order Status Breakdown
                    </h2>

                </div>

                <div class="status-breakdown-grid">

                    <?php foreach ($orderStatuses as $status => $count): ?>

                        <?php
                        $percentage = $totalOrders > 0
                            ? ($count / $totalOrders) * 100
                            : 0;
                        ?>

                        <article
                            class="status-card <?= srEsc($status) ?>"
                        >

                            <strong>
                                <?= number_format($count) ?>
                            </strong>

                            <span>
                                <?= srEsc($statusLabels[$status]) ?>
                            </span>

                            <small>
                                <?= number_format($percentage, 1) ?>%
                            </small>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- ==================================
                 RETURN & REPLACEMENT REQUESTS
            =================================== -->

            <section class="sales-panel sales-returns-panel">

                <div class="sales-panel-header">

                    <h2>
                        <i class="fa-solid fa-rotate-left"></i>
                        Return &amp; Replacement Requests
                    </h2>

                </div>

                <div class="status-breakdown-grid">

                    <?php if (!$returnRows): ?>

                        <div class="sales-empty-state sales-empty-state-inline">

                            <i class="fa-solid fa-rotate-left"></i>

                            <p>
                                No return requests in this period.
                            </p>

                        </div>

                    <?php else: ?>

                        <?php foreach ($returnRows as $row): ?>

                            <article class="status-card">

                                <strong>
                                    <?= (int) $row['total'] ?>
                                </strong>

                                <span>
                                    <?= srEsc(
                                        ucfirst($row['resolution'])
                                    ) ?>

                                    &mdash;

                                    <?= srEsc(
                                        ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $row['status']
                                            )
                                        )
                                    ) ?>
                                </span>

                            </article>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </section>

            <!-- ==================================
                 CUSTOMER BREAKDOWN
            =================================== -->

            <section class="sales-panel user-breakdown-panel">

                <div class="sales-panel-header">

                    <h2>
                        <i class="fa-solid fa-users"></i>
                        Customer Breakdown
                    </h2>

                </div>

                <div class="user-breakdown-grid">

                    <!-- REGISTERED CUSTOMERS -->

                    <div class="user-breakdown-item">

                        <i class="fa-solid fa-users"></i>

                        <strong>
                            <?= number_format(
                                (int) $customers['total']
                            ) ?>
                        </strong>

                        <span>
                            Registered Customers (All Time)
                        </span>

                    </div>

                    <!-- ACTIVE CUSTOMERS -->

                    <div class="user-breakdown-item">

                        <i class="fa-solid fa-user-check"></i>

                        <strong>
                            <?= number_format(
                                (int) $customers['active']
                            ) ?>
                        </strong>

                        <span>
                            Active Customers (All Time)
                        </span>

                    </div>

                    <!-- CUSTOMERS WHO ORDERED -->

                    <div class="user-breakdown-item">

                        <i class="fa-solid fa-bag-shopping"></i>

                        <strong>
                            <?= number_format((int) $buyers) ?>
                        </strong>

                        <span>
                            Customers Who Ordered (Period)
                        </span>

                    </div>

                </div>

            </section>

            <!-- ==================================
                 REPORT FOOTNOTE
            =================================== -->

            <p class="sales-report-footnote">
                Financial figures are grouped by the original
                order date. Return requests are grouped by their
                submission date.

                Gross collected includes recorded paid payments.
                Refund deductions require completed refund records.

                Replacements do not automatically reduce revenue.
                Product and category totals exclude shipping fees.
            </p>

        </main>

    </div>

    <!-- SIDEBAR JS -->

    <script
        nonce="<?= srEsc(pvScriptNonce()) ?>"
        src="<?= srEsc(BASE_URL) ?>/assets/js/sidemenu.js"
    ></script>

    <!-- SALES REPORT JS -->

    <script
        nonce="<?= srEsc(pvScriptNonce()) ?>"
        src="<?= srEsc(BASE_URL) ?>/assets/js/sales_report.js"
    ></script>

</body>
</html>
