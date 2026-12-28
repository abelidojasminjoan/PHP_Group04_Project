<?php
require (PROJECT_ROOT . '/app/Core/admin-skin.php');
$pageTitle='Suitability Management';
$q=is_string($_GET['q']??null)?mb_substr(trim($_GET['q']),0,150):'';$like='%'.$q.'%';
$status=is_string($_GET['status']??null)&&in_array($_GET['status'],['active','inactive'],true)?$_GET['status']:'';
$categoryId=filter_var($_GET['category']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]])?:0;
$categories=AssessmentQueries::queryCategories($conn)->fetch_all(MYSQLI_ASSOC);
$s=AssessmentQueries::prepareProductSuitabilityTags($conn);
$s->bind_param('iisssssii',$categoryId,$categoryId,$like,$like,$like,$status,$status,$categoryId,$categoryId);$s->execute();$tags=$s->get_result()->fetch_all(MYSQLI_ASSOC);
$saConfig=['tags'=>$tags];$saStyles=['concerns','suitability'];$saMainClass='skin-concerns-main sa-suitability-page';
require (PROJECT_ROOT . '/app/Controllers/layouts/_header.php');
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/suitability/suitability.php';
