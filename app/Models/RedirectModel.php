<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class RedirectModel
{
    public static function all(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM seo_redirects ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findActiveBySource(string $sourcePath): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT * FROM seo_redirects WHERE source_path = :source AND is_active = 1 LIMIT 1'
        );
        $stmt->execute(['source' => $sourcePath]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function incrementHits(int $id): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('UPDATE seo_redirects SET hits = hits + 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function create(string $source, string $target, int $statusCode = 301): int
    {
        $source = '/' . trim($source, '/');
        if ($source !== '/') {
            $source = rtrim($source, '/');
        }
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO seo_redirects (source_path, target_path, status_code, is_active)
             VALUES (:source, :target, :code, 1)'
        );
        $stmt->execute([
            'source' => $source,
            'target' => trim($target),
            'code' => in_array($statusCode, [301, 302], true) ? $statusCode : 301,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('DELETE FROM seo_redirects WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
