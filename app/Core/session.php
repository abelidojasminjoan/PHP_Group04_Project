<?php
declare(strict_types=1);

require_once (PROJECT_ROOT . '/config/app.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
