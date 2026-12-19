<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Auth;
use App\Core\Database;

class ActivityLogger
{
    public static function log(
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        string $description = '',
        array $metadata = []
    ): void {
        try {
            $pdo = Database::connection();
            $stmt = $pdo->prepare(
                'INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, metadata_json, ip_address, user_agent, created_at)
                 VALUES (:user_id, :action, :entity_type, :entity_id, :description, :metadata_json, :ip_address, :user_agent, :created_at)'
            );
            $stmt->execute([
                'user_id' => Auth::id(),
                'action' => substr($action, 0, 80),
                'entity_type' => $entityType ? substr($entityType, 0, 60) : null,
                'entity_id' => $entityId,
                'description' => substr($description, 0, 500),
                'metadata_json' => !empty($metadata) ? json_encode($metadata, JSON_UNESCAPED_UNICODE) : null,
                'ip_address' => client_ip(),
                'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            error_log('[LUXOR ACTIVITY LOG ERROR] ' . $e->getMessage());
        }
    }
}
