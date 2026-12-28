<?php
declare(strict_types=1);
require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Models/SkinProfile.php');
require_once (PROJECT_ROOT . '/app/Models/SkinMatcher.php');
require_once (PROJECT_ROOT . '/app/Models/skin-questions.php');
require_once (PROJECT_ROOT . '/app/Models/SkinQuestionBank.php');
$sqBank=SkinQuestionBank::rows($conn);
$sqQuestions=SkinQuestionBank::definitions($sqBank);
$sqGroups=[];foreach(QuestionScoring::KINDS as $kind)$sqGroups[$kind]=array_values(array_filter($sqBank,fn($q)=>$q['question_kind']===$kind));
$sqSources=SkinQuestionBank::evidenceSources($sqBank);
$sqCustomer=(int)($_SESSION['user_id']??0)>0&&($_SESSION['role']??'')==='customer';
if($sqCustomer){require_once (PROJECT_ROOT . '/app/Core/role-check.php');requirePureViaCustomer($conn);}
if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));
$sqOrigin=isset($skinProfileAccount)?'profile_edit':'quiz';
$sqSaved=$sqCustomer&&$sqOrigin==='profile_edit'?SkinProfile::load($conn,(int)$_SESSION['user_id']):null;
$sqToken=bin2hex(random_bytes(32));
$_SESSION['skin_assessment_tokens']=array_filter($_SESSION['skin_assessment_tokens']??[],fn($v)=>$v['expires']>=time());
if(count($_SESSION['skin_assessment_tokens'])>=20)array_shift($_SESSION['skin_assessment_tokens']);
$_SESSION['skin_assessment_tokens'][$sqToken]=['origin'=>$sqOrigin,'expires'=>time()+3600,'questionnaire_version'=>SkinQuestionBank::fingerprint($sqBank)];
$sqChoices=SkinProfile::choices($conn);
$sqBoot=['baseUrl'=>BASE_URL,'csrfToken'=>$_SESSION['csrf_token'],'assessmentToken'=>$sqToken,'canSave'=>$sqCustomer,'questions'=>$sqQuestions,'observations'=>$sqGroups['observation'],'questionBank'=>$sqBank,'scoringKeys'=>array_column($sqGroups['skin_type'],'question_key'),'sensitivityKeys'=>array_column($sqGroups['sensitivity'],'question_key'),'clarificationKeys'=>array_column($sqGroups['clarification'],'question_key'),'choices'=>$sqChoices,'guided'=>($_GET['path']??'')==='guided',
    'edit'=>isset($_GET['edit']),'saved'=>$sqSaved?['profile'=>$sqSaved,'matches'=>SkinMatcher::match($conn,$sqSaved),'saved'=>true]:null];
$sqBoot['sources']=$sqSources;
function sqEsc(mixed $value):string{return pvHtml((string)$value,ENT_QUOTES,'UTF-8');}
function sqQuestion(string $key,array $definition):void {?>
    <fieldset class="sq-question" data-question="<?= sqEsc($key) ?>"><legend><?= sqEsc($definition[0]) ?></legend><div class="sq-options">
        <?php foreach($definition[1] as $index=>$label):?><label class="sq-choice"><input type="radio" name="<?= sqEsc($key) ?>" value="<?= chr(65+$index) ?>"><span><?= sqEsc($label) ?></span></label><?php endforeach; ?>
    </div></fieldset>
<?php }
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/skin-match.php';
