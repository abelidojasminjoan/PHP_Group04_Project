<?php
require (PROJECT_ROOT . '/app/Core/admin-skin.php');
$pageTitle='Skin Type Management';
$types=AssessmentQueries::queryProductSkinTypes($conn)->fetch_all(MYSQLI_ASSOC);
$saConfig=['types'=>$types];
$saStyles=['concerns','skin-types'];
$saMainClass='skin-concerns-main sa-types-page';
require (PROJECT_ROOT . '/app/Controllers/layouts/_header.php');
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/skin-types/skin-types.php';
