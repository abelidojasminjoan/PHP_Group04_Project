<?php
declare(strict_types=1);
require_once PROJECT_ROOT . '/app/Models/StaffAccounts.php';

function createPureViaRiderAccount(mysqli $conn, int $adminId, string $email, ?callable $send = null): int
{
    $policy=securityPolicy($conn);
    $characters='';
    foreach (['uppercase'=>'ABCDEFGHIJKLMNOPQRSTUVWXYZ','lowercase'=>'abcdefghijklmnopqrstuvwxyz','number'=>'0123456789','special_character'=>'!@#$%&*?'] as $type=>$alphabet) {
        if (!$policy['require_'.$type]) continue;
        for ($i=0;$i<$policy['min_'.$type];$i++) $characters.=$alphabet[random_int(0,strlen($alphabet)-1)];
    }
    $alphabet='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%&*?';
    while (strlen($characters)<max(24,$policy['password_min_length'])) $characters.=$alphabet[random_int(0,strlen($alphabet)-1)];
    if (strlen($characters)>72) throw new DomainException('The password policy cannot be met within the supported password length.');
    $parts=str_split($characters);
    for ($i=count($parts)-1;$i>0;$i--) { $j=random_int(0,$i);[$parts[$i],$parts[$j]]=[$parts[$j],$parts[$i]]; }
    $password=implode('',$parts);
    $send ??= static fn(string $address,string $name,string $initial):bool=>sendPureViaStaffInvitation($address,$name,$initial,'rider');
    return createPureViaStaffAccount($conn,$adminId,$email,$password,$send,4);
}
