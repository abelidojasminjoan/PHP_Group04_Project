<?php
require_once (PROJECT_ROOT . '/app/Core/role-check.php');
requirePureViaCustomer($conn);
$skinProfileAccount=true;
require (PROJECT_ROOT . '/app/Controllers/storefront/skin-match.php');
