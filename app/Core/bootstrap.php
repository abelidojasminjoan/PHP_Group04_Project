<?php
declare(strict_types=1);
if (!defined('PROJECT_ROOT')) define('PROJECT_ROOT', dirname(__DIR__, 2));
spl_autoload_register(static function (string $class): void {
    if (!preg_match('/\A[A-Za-z_][A-Za-z0-9_]*\z/D', $class)) return;
    foreach (['Models', 'Services', 'Core'] as $folder) {
        $file = PROJECT_ROOT . '/app/' . $folder . '/' . $class . '.php';
        if (is_file($file)) { require_once $file; return; }
    }
});