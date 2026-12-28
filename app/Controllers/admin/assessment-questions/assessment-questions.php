<?php
require (PROJECT_ROOT . '/app/Core/admin-skin.php');
require (PROJECT_ROOT . '/app/Models/SkinQuestionBank.php');
$questions=SkinQuestionBank::rows($conn,false);
$concerns=AssessmentQueries::querySkinConcerns($conn)->fetch_all(MYSQLI_ASSOC);
$types=AssessmentQueries::querySkinTypes($conn)->fetch_all(MYSQLI_ASSOC);
$concernLabels=array_column($concerns,'label','id');$typeLabels=array_column($types,'label','id');
$pageTitle='Assessment Questions';
$saStyles=['assessment-questions'];
$saConfig=['questionBank'=>$questions,'sources'=>SkinEvidence::sources(),'concerns'=>$concerns,'types'=>$types];
require (PROJECT_ROOT . '/app/Controllers/layouts/_header.php');
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/assessment-questions/assessment-questions.php';
