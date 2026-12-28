<?php
declare(strict_types=1);
require_once PROJECT_ROOT . '/config/db.php';
require_once PROJECT_ROOT . '/app/Core/role-check.php';
require_once PROJECT_ROOT . '/app/Core/csrf.php';
$currentUser=requirePureViaAdminOrStaff($conn);
$deliveryTeam=true;$dashboard=false;$pageTitle='Deliveries';
$deliveries=DeliveryManagement::dispatchRows($conn,(int)$currentUser['id']);
$statuses=['unassigned'=>'Unassigned']+DeliveryManagement::STATUSES;
$counts=array_fill_keys(array_keys($statuses),0);
foreach ($deliveries as $delivery) $counts[$delivery['status']]++;
$filter=is_string($_GET['status']??null)&&isset($statuses[$_GET['status']])?$_GET['status']:'';
$deliveryEndpoint=BASE_URL.'/actions/deliveries/manage.php';
$csrfToken=csrfToken();
require PROJECT_ROOT . '/app/Views/delivery/dashboard.php';
