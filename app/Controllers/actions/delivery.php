<?php
declare(strict_types=1);
require_once PROJECT_ROOT . '/config/db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
function deliveryReply(array $data,int $status=200):never {
    http_response_code($status);echo pvJson($data);exit;
}
$actorId=(int)($_SESSION['user_id']??0);
if (!$actorId) deliveryReply(['success'=>false,'message'=>'Please sign in again.'],401);
try { DeliveryManagement::actor($conn,$actorId,$deliveryTeam?[1,2]:[4]); }
catch (DomainException $error) { deliveryReply(['success'=>false,'message'=>$error->getMessage()],403); }
try {
    $method=$_SERVER['REQUEST_METHOD']??'GET';
    if (!in_array($method,['GET','POST'],true)) { header('Allow: GET, POST');deliveryReply(['success'=>false,'message'=>'Method not allowed.'],405); }
    if ($method==='POST') {
        $raw=file_get_contents('php://input',false,null,0,8193);
        if (strlen($raw)>8192) deliveryReply(['success'=>false,'message'=>'Request too large.'],413);
        $data=json_decode($raw,true,16,JSON_THROW_ON_ERROR);
        if (!is_array($data)) throw new InvalidArgumentException('Invalid request.');
        $token=$data['csrf_token']??null;$expected=$_SESSION['csrf_token']??null;
        if (!is_string($token)||!is_string($expected)||$expected===''||!hash_equals($expected,$token)) deliveryReply(['success'=>false,'message'=>'Your session changed. Refresh the page and try again.'],403);
    } else { $data=$_GET; }
    $id=filter_var($data['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    if (!$id) throw new InvalidArgumentException('Invalid delivery.');
    if ($method==='GET') $delivery=$deliveryTeam?DeliveryManagement::dispatchDetails($conn,$actorId,$id):DeliveryManagement::details($conn,$actorId,$id);
    else $delivery=$deliveryTeam?DeliveryManagement::assign($conn,$actorId,$id,$data):DeliveryManagement::update($conn,$actorId,$id,$data);
    deliveryReply(['success'=>true,'delivery'=>$delivery,'riders'=>$deliveryTeam?DeliveryManagement::riders($conn):[]]);
} catch (OutOfBoundsException $error) { deliveryReply(['success'=>false,'message'=>$error->getMessage()],404); }
catch (InvalidArgumentException|JsonException $error) { deliveryReply(['success'=>false,'message'=>$error instanceof JsonException?'Invalid request.':$error->getMessage()],422); }
catch (DomainException $error) { deliveryReply(['success'=>false,'message'=>$error->getMessage()],409); }
catch (Throwable $error) { error_log('Delivery request failed: '.get_class($error));deliveryReply(['success'=>false,'message'=>'Unable to load or save the delivery. Please try again.'],500); }
