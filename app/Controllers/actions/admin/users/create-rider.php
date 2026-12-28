<?php
declare(strict_types=1);
require_once PROJECT_ROOT . '/config/db.php';
require_once PROJECT_ROOT . '/app/Models/RiderAccounts.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function riderCreateResponse(int $status,bool $success,string $message):never {
    http_response_code($status);echo pvJson(['success'=>$success,'message'=>$message]);exit;
}
if (($_SERVER['REQUEST_METHOD']??'')!=='POST') riderCreateResponse(405,false,'Method not allowed.');
$adminId=(int)($_SESSION['user_id']??0);
if (!$adminId) riderCreateResponse(401,false,'Please sign in as an administrator.');
try { DeliveryManagement::actor($conn,$adminId,[1]); }
catch (DomainException $error) { riderCreateResponse(403,false,'Administrator access is required.'); }
$token=$_POST['csrf_token']??null;
if (!is_string($token)||!is_string($_SESSION['csrf_token']??null)||$_SESSION['csrf_token']===''||!hash_equals($_SESSION['csrf_token'],$token)) riderCreateResponse(403,false,'Refresh the page and try again.');
$email=$_POST['email']??null;
if (!is_string($email)) riderCreateResponse(422,false,'Enter a valid email address.');
try {
    createPureViaRiderAccount($conn,$adminId,$email);
    riderCreateResponse(201,true,'Rider account created. Sign-in details have been emailed. The rider must verify the email and activate the account before receiving deliveries.');
} catch (InvalidArgumentException $error) { riderCreateResponse(422,false,$error->getMessage()); }
catch (DomainException $error) { riderCreateResponse(409,false,$error->getMessage()); }
catch (Throwable $error) { error_log('Rider account creation failed: '.get_class($error));riderCreateResponse(500,false,'Unable to create or email the rider account. Check mail settings and try again.'); }
