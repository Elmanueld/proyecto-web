<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $localFile = __DIR__ . '/database.local.php';
        $local = is_file($localFile) ? require $localFile : [];
        $host = (string)($local['host'] ?? getenv('DB_HOST') ?: '127.0.0.1');
        $name = (string)($local['name'] ?? getenv('DB_NAME') ?: 'dblibreria');
        $user = (string)($local['user'] ?? getenv('DB_USER') ?: 'root');
        $pass = (string)($local['pass'] ?? getenv('DB_PASS') ?: '');
        return new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
