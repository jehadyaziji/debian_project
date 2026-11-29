<?php

$env = getenv('APP_ENV');

$configFile = match ($env) {
    'development' => '/etc/webdiscount/database-dev.php',
    'production' => '/etc/webdiscount/database.php',
    default => throw new RuntimeException('Unknown environment')
};

$config = require $configFile;

try {
    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4",
        $config['username'],
        $config['password']
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Database connection failed.');
}
echo $pdo->query("SELECT DATABASE()")->fetchColumn();
