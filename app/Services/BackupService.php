<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use PDO;

class BackupService
{
    public static function generateSqlDump(): array
    {
        $pdo = Database::connection();
        $driver = Database::driver();
        $backupDir = LUXOR_ROOT . '/storage/backups';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0750, true);
        }

        $fileName = 'luxor_backup_' . date('Ymd_His') . '.sql';
        $fullPath = $backupDir . '/' . $fileName;

        $sql = "-- ==================================================================\n";
        $sql .= "-- LUXOR NEGÓCIOS IMOBILIÁRIOS — BACKUP DO BANCO DE DADOS\n";
        $sql .= "-- Gerado em: " . date('d/m/Y H:i:s') . "\n";
        $sql .= "-- ==================================================================\n\n";

        if ($driver === 'mysql') {
            $sql .= "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n";
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

            foreach ($tables as $table) {
                $table = (string) $table;
                $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_NUM);
                $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
                $sql .= ($createRow[1] ?? '') . ";\n\n";

                $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $cols = array_map(static fn($c) => "`{$c}`", array_keys($row));
                    $vals = array_map(static function ($v) use ($pdo) {
                        if ($v === null) {
                            return 'NULL';
                        }
                        return $pdo->quote((string) $v);
                    }, array_values($row));

                    $sql .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n";
            }
            $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";
        } else {
            $tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($tables as $t) {
                $sql .= $t['sql'] . ";\n";
                $rows = $pdo->query("SELECT * FROM \"{$t['name']}\"")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $cols = array_map(static fn($c) => "\"{$c}\"", array_keys($row));
                    $vals = array_map(static fn($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row));
                    $sql .= "INSERT INTO \"{$t['name']}\" (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n";
            }
        }

        file_put_contents($fullPath, $sql, LOCK_EX);
        @chmod($fullPath, 0640);

        return [
            'filename' => $fileName,
            'path' => $fullPath,
            'size' => filesize($fullPath) ?: 0,
        ];
    }

    public static function listBackups(): array
    {
        $backupDir = LUXOR_ROOT . '/storage/backups';
        if (!is_dir($backupDir)) {
            return [];
        }
        $files = glob($backupDir . '/*.sql') ?: [];
        usort($files, static fn($a, $b) => filemtime($b) <=> filemtime($a));
        $result = [];
        foreach ($files as $f) {
            $result[] = [
                'filename' => basename($f),
                'size' => filesize($f) ?: 0,
                'created_at' => date('Y-m-d H:i:s', filemtime($f) ?: time()),
            ];
        }
        return $result;
    }
}
