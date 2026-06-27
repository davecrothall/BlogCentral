<?php

function getAppDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=mysql;dbname=APP_DB;charset=utf8mb4";
        $pdo = new PDO($dsn, "app_user", "ZSY6IocbtsM0pom6r3cnurUL6lxb4eXb", [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function getCustomerDB(string $dbName): PDO {
    static $instances = [];
    if (!isset($instances[$dbName])) {
        $dsn = "mysql:host=mysql;dbname={$dbName};charset=utf8mb4";
        $instances[$dbName] = new PDO($dsn, "app_user", "ZSY6IocbtsM0pom6r3cnurUL6lxb4eXb", [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $instances[$dbName];
}
