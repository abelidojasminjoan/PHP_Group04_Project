<?php

/* =========================================================
   PUREVIA
   SHARED ADMIN + STAFF SIDEBAR
========================================================= */


require_once (PROJECT_ROOT . '/app/Core/role-check.php');

$currentUser = requireRole($conn, [1,2,4]);
$currentRole = $_SESSION['role'];
$isAdmin = $currentRole === 'admin';
$isStaff = $currentRole === 'staff';
$isRider = $currentRole === 'rider';


/* =========================================================
   CURRENT DATABASE INFORMATION
========================================================= */

$sidebarFirstName =
    trim($currentUser['first_name'] ?? '');

$sidebarLastName =
    trim($currentUser['last_name'] ?? '');

$sidebarEmail =
    trim($currentUser['email'] ?? '');


$sidebarFullName = trim(
    $sidebarFirstName . ' ' . $sidebarLastName
);


/* Fallback if name is empty */

if ($sidebarFullName === '') {
    $sidebarFullName = 'PureVia User';
}


/* Avatar initial */

$sidebarInitial = strtoupper(
    substr(
        $sidebarFirstName !== ''
            ? $sidebarFirstName
            : $sidebarFullName,
        0,
        1
    )
);


/* =========================================================
   REFRESH SESSION FROM DATABASE
========================================================= */

/*
|--------------------------------------------------------------------------
| The database is the source of truth.
|--------------------------------------------------------------------------
| These session values are refreshed so the rest of the website
| receives the latest account information.
*/

$_SESSION['user_id'] =
    (int) $currentUser['id'];

$_SESSION['role_id'] =
    (int) $currentUser['role_id'];

$_SESSION['role'] =
    $currentRole;

$_SESSION['first_name'] =
    $sidebarFirstName;

$_SESSION['last_name'] =
    $sidebarLastName;

$_SESSION['name'] =
    $sidebarFirstName;

$_SESSION['email'] =
    $sidebarEmail;


/* =========================================================
   PANEL INFORMATION
========================================================= */

if ($isAdmin) {

    $panelName = 'Admin Panel';

    $dashboardUrl =
        BASE_URL . '/admin/dashboard.php';

} elseif ($isRider) {
    $panelName = 'Rider Panel';
    $dashboardUrl = BASE_URL . '/rider/dashboard.php';
} else {

    $panelName = 'Staff Panel';

    $dashboardUrl =
        BASE_URL . '/staff/dashboard.php';
}


/* =========================================================
   PAGE PATHS
========================================================= */

/*
|--------------------------------------------------------------------------
| Admin pages
|--------------------------------------------------------------------------
*/

$adminBase =
    BASE_URL . '/admin';


/*
|--------------------------------------------------------------------------
| Staff pages
|--------------------------------------------------------------------------
*/

$staffBase =
    BASE_URL . '/staff';


/* =========================================================
   CURRENT PAGE
========================================================= */

$currentPath =
    $_SERVER['PHP_SELF'] ?? '';


/* =========================================================
   ACTIVE LINK FUNCTION
========================================================= */

if (!function_exists('sidebarActive')) {

    function sidebarActive(string $path): string
    {
        global $currentPath;

        return strpos(
            $currentPath,
            $path
        ) !== false
            ? 'active'
            : '';
    }
}


/* =========================================================
   CREATE ROLE-SPECIFIC LINKS
========================================================= */

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

if ($isAdmin) {

    $productsUrl =
        $adminBase . '/products/products.php';

    $inventoryUrl =
        $adminBase . '/inventory/inventory.php';

    $ordersUrl =
        $adminBase . '/orders/orders.php';

    $paymentsUrl =
        $adminBase . '/payments/payments.php';
}


/*
|--------------------------------------------------------------------------
| STAFF
|--------------------------------------------------------------------------
*/

else {

    $productsUrl =
        $staffBase . '/products/products.php';

    $inventoryUrl =
        $staffBase . '/inventory/inventory.php';

    $ordersUrl =
        $staffBase . '/orders/orders.php';

    $paymentsUrl =
        $staffBase . '/payments/payments.php';
}

?>
<?php
require PROJECT_ROOT . '/app/Views/partials/sidemenu.php';
