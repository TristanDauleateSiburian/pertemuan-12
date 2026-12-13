<?php
declare(strict_types=1);

final class Database
{
    public static function koneksi(): PDO
    {
        $lokal = __DIR__ . '/../../config.local.php';
        $config = is_file($lokal) ? require $lokal : [];
        $port = (int) ($config['port'] ?? 3306);
        return new PDO(
            "mysql:host=127.0.0.1;port=$port;dbname=pbo_sekolah_12;charset=utf8mb4",
            $config['user'] ?? 'root',
            $config['password'] ?? '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
}
