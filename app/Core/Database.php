<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private static ?PDO $pdo = null;
    private static array $config = [];

    public static function init(array $config): void
    {
        self::$config = $config;
    }

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $driver = self::$config['driver'] ?? 'mysql';

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            if ($driver === 'sqlite') {
                $sqlitePath = self::$config['sqlite_path'] ?? (LUXOR_ROOT . '/storage/database.sqlite');
                self::$pdo = new PDO('sqlite:' . $sqlitePath, null, null, $options);
                self::$pdo->exec('PRAGMA foreign_keys = ON;');
            } else {
                $host = self::$config['host'] ?? '127.0.0.1';
                $port = (int) (self::$config['port'] ?? 3306);
                $db = self::$config['database'] ?? 'luxor_imobiliaria';
                $charset = self::$config['charset'] ?? 'utf8mb4';
                $dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";
                $options[PDO::MYSQL_ATTR_INIT_COMMAND] = "SET NAMES {$charset} COLLATE {$charset}_unicode_ci";

                self::$pdo = new PDO(
                    $dsn,
                    (string) (self::$config['username'] ?? ''),
                    (string) (self::$config['password'] ?? ''),
                    $options
                );
            }
        } catch (PDOException $e) {
            error_log('[LUXOR DB ERROR] ' . $e->getMessage());
            throw new RuntimeException('Não foi possível conectar ao banco de dados. Verifique o arquivo .env.');
        }

        return self::$pdo;
    }

    public static function driver(): string
    {
        return (string) (self::$config['driver'] ?? 'mysql');
    }

    public static function isConnected(): bool
    {
        try {
            self::connection()->query('SELECT 1');
            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
