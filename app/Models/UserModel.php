<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\FallbackData;
use PDO;

class UserModel
{
    public static function all(): array
    {
        $pdo = Database::connection();
        return $pdo->query(
            'SELECT u.*, r.name AS role_name, r.slug AS role_slug,
                    b.id AS broker_id, b.creci, b.whatsapp, b.specialty, b.is_featured
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             LEFT JOIN brokers b ON b.user_id = u.id
             ORDER BY r.id ASC, u.name ASC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function roles(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM roles ORDER BY id ASC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function brokers(bool $onlyActive = true): array
    {
        if (!Database::isConnected()) {
            return FallbackData::brokers();
        }
        $pdo = Database::connection();
        $sql = 'SELECT b.*, u.name, u.email, u.phone, u.avatar, r.slug AS role_slug
                FROM brokers b
                INNER JOIN users u ON u.id = b.user_id
                INNER JOIN roles r ON r.id = u.role_id'
                . ($onlyActive ? ' WHERE b.is_active = 1 AND u.is_active = 1' : '')
                . ' ORDER BY b.is_featured DESC, u.name ASC';
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name,
                    b.id AS broker_id, b.creci, b.whatsapp, b.specialty, b.bio, b.photo, b.commission_rate, b.is_featured
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             LEFT JOIN brokers b ON b.user_id = u.id
             WHERE u.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO users (role_id, name, email, password_hash, phone, avatar, is_active)
             VALUES (:role_id, :name, :email, :password_hash, :phone, :avatar, :is_active)'
        );
        $stmt->execute([
            'role_id' => (int) $data['role_id'],
            'name' => trim((string) $data['name']),
            'email' => strtolower(trim((string) $data['email'])),
            'password_hash' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
            'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            'avatar' => !empty($data['photo']) ? (string) $data['photo'] : null,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
        $userId = (int) $pdo->lastInsertId();

        if (!empty($data['creci']) || !empty($data['is_broker']) || !empty($data['photo'])) {
            self::syncBroker($userId, $data);
        }

        return $userId;
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $sql = 'UPDATE users SET role_id = :role_id, name = :name, email = :email, phone = :phone, is_active = :is_active';
        $params = [
            'role_id' => (int) $data['role_id'],
            'name' => trim((string) $data['name']),
            'email' => strtolower(trim((string) $data['email'])),
            'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'id' => $id,
        ];

        if (!empty($data['password'])) {
            $sql .= ', password_hash = :password_hash';
            $params['password_hash'] = password_hash((string) $data['password'], PASSWORD_DEFAULT);
        }

        if (!empty($data['photo'])) {
            $sql .= ', avatar = :avatar';
            $params['avatar'] = (string) $data['photo'];
        }

        $sql .= ' WHERE id = :id';
        $pdo->prepare($sql)->execute($params);

        if (!empty($data['creci']) || !empty($data['is_broker']) || !empty($data['photo'])) {
            self::syncBroker($id, $data);
        }
    }

    public static function updatePassword(int $userId, string $newPassword): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $stmt->execute([
            'hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => $userId,
        ]);
    }

    private static function syncBroker(int $userId, array $data): void
    {
        $pdo = Database::connection();
        $check = $pdo->prepare('SELECT id, photo FROM brokers WHERE user_id = :uid LIMIT 1');
        $check->execute(['uid' => $userId]);
        $existingBroker = $check->fetch(PDO::FETCH_ASSOC);

        $photo = !empty($data['photo']) ? (string) $data['photo'] : ($existingBroker['photo'] ?? null);

        $params = [
            'creci' => trim((string) ($data['creci'] ?? 'Em atualização')),
            'whatsapp' => clean_phone((string) ($data['whatsapp'] ?? $data['phone'] ?? '')) ?: null,
            'specialty' => trim((string) ($data['specialty'] ?? '')) ?: null,
            'bio' => trim((string) ($data['bio'] ?? '')) ?: null,
            'photo' => $photo,
            'commission_rate' => parse_decimal($data['commission_rate'] ?? null),
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ];

        if ($existingBroker) {
            $params['id'] = (int) $existingBroker['id'];
            $pdo->prepare(
                'UPDATE brokers SET creci = :creci, whatsapp = :whatsapp, specialty = :specialty,
                 bio = :bio, photo = :photo, commission_rate = :commission_rate, is_featured = :is_featured, is_active = :is_active
                 WHERE id = :id'
            )->execute($params);
        } else {
            $params['user_id'] = $userId;
            $pdo->prepare(
                'INSERT INTO brokers (user_id, creci, whatsapp, specialty, bio, photo, commission_rate, is_featured, is_active)
                 VALUES (:user_id, :creci, :whatsapp, :specialty, :bio, :photo, :commission_rate, :is_featured, :is_active)'
            )->execute($params);
        }
    }

    public static function recentActivityLogs(int $limit = 100): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT al.*, u.name AS user_name, u.email AS user_email
             FROM activity_logs al
             LEFT JOIN users u ON u.id = al.user_id
             ORDER BY al.id DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
