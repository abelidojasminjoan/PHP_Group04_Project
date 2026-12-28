<?php
declare(strict_types=1);
require_once (PROJECT_ROOT . '/app/Core/role-check.php');
requirePureViaAdmin($conn);
require_once (PROJECT_ROOT . '/app/Core/csrf.php');
header('Cache-Control: no-store');
function saEsc(mixed $value):string{return pvHtml((string)$value,ENT_QUOTES,'UTF-8');}
