<?php
declare(strict_types=1);

require_once __DIR__ . '/.env.php';

function get_master_db(): PDO
{
    $host = $_ENV['MASTER_DB_HOST'] ?? 'mysql';
    $port = (int)($_ENV['MASTER_DB_PORT'] ?? 3306);
    $name = $_ENV['MASTER_DB_NAME'] ?? 'blog_master';
    $user = $_ENV['MASTER_DB_USER'] ?? 'master_user';
    $pass = $_ENV['MASTER_DB_PASS'] ?? '';

    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 5,
    ]);
    return $pdo;
}

function resolve_tenant(): array
{
    $host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);

    try {
        $pdo  = get_master_db();
        $stmt = $pdo->prepare(
            "SELECT * FROM tenants WHERE domain = :domain AND is_active = 1 LIMIT 1"
        );
        $stmt->execute([':domain' => $host]);
        $tenant = $stmt->fetch();
    } catch (PDOException $e) {
        error_log('Tenant resolution failed: ' . $e->getMessage());
        $tenant = false;
    }

    if (!$tenant) {
        http_response_code(404);
        echo '<h1>Blog not found</h1><p>This domain is not registered.</p>';
        exit;
    }

    return $tenant;
}

$tenant = resolve_tenant();
