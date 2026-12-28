<?php
declare(strict_types=1);

/* =====================================
   PUREVIA - ABOUT US / OUR STORY
===================================== */

require_once (PROJECT_ROOT . '/config/app.php');
require_once (PROJECT_ROOT . '/config/db.php');

$pageTitle = 'Our Story | PureVia Skin Ecosystem';

$baseUrl = htmlspecialchars(
    BASE_URL,
    ENT_QUOTES,
    'UTF-8'
);
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/about_us.php';
