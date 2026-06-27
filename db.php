<?php
declare(strict_types=1);

/**
 * Tenant-aware DB connection
 * --------------------------
 * Requires $tenant to be set by config/tenant.php before this file is included.
 * Connects to the tenant's own database (not the master).
 */

if (!isset($tenant) || !is_array($tenant)) {
    throw new RuntimeException('db.php requires $tenant to be resolved first. Include config/tenant.php before db.php.');
}

function get_db_connection(): PDO
{
    global $tenant;

    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $host     = $tenant['db_host'] ?? 'app_mysql';
    $port     = (int)($tenant['db_port'] ?? 3306);
    $database = $tenant['db_name'];
    $username = $tenant['db_user'];
    $password = $tenant['db_pass'];

    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 10,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET SESSION wait_timeout=10",
    ]);

    return $pdo;
}
