<?php
require_once (PROJECT_ROOT . '/config/db.php');
require_once (PROJECT_ROOT . '/app/Core/role-check.php');
require_once (PROJECT_ROOT . '/app/Core/csrf.php');
require_once (PROJECT_ROOT . '/app/Models/ReturnManagement.php');
requirePureViaAdmin($conn);
$csrfToken=csrfToken();$pageTitle='Returns';
$returns=ReturnManagement::rows($conn,'SELECT r.id,r.order_id,r.reason,r.resolution,r.status,r.created_at,o.order_number,o.first_name,o.last_name,SUM(ri.quantity) AS quantity,SUM(ri.quantity*i.unit_price) AS amount,GROUP_CONCAT(i.product_name ORDER BY i.id SEPARATOR ", ") AS items FROM order_return_requests r JOIN orders o ON o.id=r.order_id JOIN order_return_items ri ON ri.return_request_id=r.id JOIN order_items i ON i.id=ri.order_item_id GROUP BY r.id,r.order_id,r.reason,r.resolution,r.status,r.created_at,o.order_number,o.first_name,o.last_name ORDER BY r.created_at DESC,r.id DESC');
$counts=['pending'=>0,'approved'=>0,'completed'=>0];foreach($returns as $return){if(isset($counts[$return['status']]))$counts[$return['status']]++;}
function retEsc($text):string{return pvHtml((string)($text??''));}
?>
<?php
require PROJECT_ROOT . '/app/Views/admin/returns/returns.php';
