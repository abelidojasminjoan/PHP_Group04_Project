<?php
declare(strict_types=1);
require_once (PROJECT_ROOT . '/config/db.php');
header('Cache-Control: no-store, private');
if(!empty($_SESSION['user_id'])){header('Location: '.BASE_URL.'/login.php');exit;}
$_SESSION['csrf_token']??=bin2hex(random_bytes(32));
if(isset($_SESSION['password_reset_grant'])&&(int)$_SESSION['password_reset_grant']['verified_at']<time()-600){
    unset($_SESSION['password_reset_grant'],$_SESSION['password_reset_challenge']);
    $_SESSION['password_reset_error']='Your verification expired. Request a new code.';
}
$challenge=$_SESSION['password_reset_challenge']??null;
$grant=$_SESSION['password_reset_grant']??null;
$step=$grant?'reset':($challenge?'verify':'email');
$error=$_SESSION['password_reset_error']??'';$notice=$_SESSION['password_reset_notice']??'';
unset($_SESSION['password_reset_error'],$_SESSION['password_reset_notice']);
$policy=securityPolicy($conn);
$heading=['email'=>'Forgot password?','verify'=>'Check your email','reset'=>'Create a new password'][$step];
$subtitle=['email'=>'Enter the email address registered with PureVia.','verify'=>'Enter the six-digit code sent to '.($challenge['email']??'your email').'.','reset'=>'Choose a new password for your PureVia account.'][$step];
$wait=$challenge?max(0,60-(time()-(int)$challenge['requested_at'])):0;
?>
<?php
require PROJECT_ROOT . '/app/Views/storefront/forgot-password.php';
