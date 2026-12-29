<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Core/bootstrap.php';


require_once (PROJECT_ROOT . '/config/app.php');

// Database configuration from .env
$dbHost = $_ENV['DB_HOST'] ?? 'localhost';
$dbPort = (int) ($_ENV['DB_PORT'] ?? 3306);
$dbName = $_ENV['DB_NAME'] ?? 'purevia_db';
$dbUsername = $_ENV['DB_USERNAME'] ?? 'root';
$dbPassword = $_ENV['DB_PASSWORD'] ?? '';

// Enable MySQLi exceptions
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $useTls = filter_var($_ENV['DB_SSL'] ?? 'false', FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    if ($useTls === null) {
        throw new RuntimeException('DB_SSL must be true or false.');
    }
    $conn = mysqli_init();
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
    if ($useTls) {
        $ca = trim((string) ($_ENV['DB_SSL_CA'] ?? ini_get('openssl.cafile')));
        if ($ca === '' && is_readable('/etc/ssl/certs/ca-certificates.crt')) {
            $ca = '/etc/ssl/certs/ca-certificates.crt';
        }
        if ($ca === '' || !is_readable($ca)) {
            throw new RuntimeException('Set DB_SSL_CA to a readable trusted CA certificate file.');
        }
        $conn->ssl_set(null, null, $ca, null, null);
        $conn->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    }
    $conn->real_connect(
        $dbHost,
        $dbUsername,
        $dbPassword,
        $dbName,
        $dbPort,
        null,
        $useTls ? MYSQLI_CLIENT_SSL : 0
    );

    if ($useTls) {
        $cipher = $conn->query("SHOW SESSION STATUS LIKE 'Ssl_cipher'")->fetch_assoc();
        if (empty($cipher['Value'])) {
            throw new RuntimeException('The database connection did not negotiate TLS.');
        }
    }

    $conn->set_charset('utf8mb4');

} catch (Throwable $e) {
    error_log('PureVia Database Error: ' . $e->getMessage());

    http_response_code(500);
    exit('Unable to connect to the database.');
}

require_once (PROJECT_ROOT . '/app/Models/security-policy.php');
require_once (PROJECT_ROOT . '/app/Models/SessionVersion.php');
enforcePureViaSessionVersion($conn);
$pureViaRequestPolicy = securityPolicy($conn);
enforcePureViaSessionTimeout(
    $pureViaRequestPolicy,
    !defined('PUREVIA_SESSION_STATUS_REQUEST')
);
enforcePureViaPasswordExpiry($conn, $pureViaRequestPolicy);
