<?php
declare(strict_types=1);

namespace App\Core;

use App\Services\ActivityLogger;
use PDO;

class Auth
{
    private const USER_SESSION_KEY = '_luxor_auth_user_id';
    private static ?array $cachedUser = null;
    private static ?array $cachedPermissions = null;

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function user(): ?array
    {
        if (self::$cachedUser !== null) {
            return self::$cachedUser;
        }

        $userId = Session::get(self::USER_SESSION_KEY);
        if (!$userId) {
            return null;
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT u.id, u.role_id, u.name, u.email, u.phone, u.avatar, u.is_active, u.last_login_at, u.password_hash,
                    r.slug AS role_slug, r.name AS role_name,
                    b.id AS broker_id, b.creci AS broker_creci, b.whatsapp AS broker_whatsapp
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             LEFT JOIN brokers b ON b.user_id = u.id
             WHERE u.id = :id AND u.is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['id' => (int) $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            self::logout();
            return null;
        }

        $user['uses_default_password'] = password_verify('password', (string) $user['password_hash']);
        unset($user['password_hash']);

        self::$cachedUser = $user;
        return self::$cachedUser;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function brokerId(): ?int
    {
        $user = self::user();
        return ($user && !empty($user['broker_id'])) ? (int) $user['broker_id'] : null;
    }

    public static function roleSlug(): ?string
    {
        $user = self::user();
        return $user ? (string) $user['role_slug'] : null;
    }

    public static function isAdmin(): bool
    {
        return self::roleSlug() === 'admin';
    }

    public static function isManager(): bool
    {
        return self::roleSlug() === 'manager';
    }

    public static function isBroker(): bool
    {
        return self::roleSlug() === 'broker';
    }

    public static function permissions(): array
    {
        if (self::$cachedPermissions !== null) {
            return self::$cachedPermissions;
        }
        $user = self::user();
        if (!$user) {
            return [];
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT p.slug
             FROM permissions p
             INNER JOIN role_permissions rp ON rp.permission_id = p.id
             WHERE rp.role_id = :role_id'
        );
        $stmt->execute(['role_id' => (int) $user['role_id']]);
        self::$cachedPermissions = $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
        return self::$cachedPermissions;
    }

    public static function can(string $permission): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        if ($user['role_slug'] === 'admin') {
            return true;
        }
        return in_array($permission, self::permissions(), true);
    }

    public static function isLockedOut(string $email, string $ip): bool
    {
        $maxAttempts = (int) app_config('security.login_max_attempts', 5);
        $lockoutMinutes = (int) app_config('security.login_lockout_minutes', 15);
        $cutoff = date('Y-m-d H:i:s', time() - ($lockoutMinutes * 60));

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts
             WHERE success = 0 AND attempted_at >= :cutoff
               AND (ip_address = :ip OR email = :email)'
        );
        $stmt->execute([
            'cutoff' => $cutoff,
            'ip' => $ip,
            'email' => strtolower(trim($email)),
        ]);

        return ((int) $stmt->fetchColumn()) >= $maxAttempts;
    }

    public static function attempt(string $email, string $password): array
    {
        $email = strtolower(trim($email));
        $ip = client_ip();

        if (self::isLockedOut($email, $ip)) {
            $minutes = (int) app_config('security.login_lockout_minutes', 15);
            return [
                'ok' => false,
                'message' => "Muitas tentativas de acesso. Aguarde {$minutes} minutos antes de tentar novamente.",
            ];
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT id, name, email, password_hash, is_active FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $valid = $user && (int) $user['is_active'] === 1 && password_verify($password, (string) $user['password_hash']);

        self::recordAttempt($email, $ip, $valid);

        if (!$valid) {
            return [
                'ok' => false,
                'message' => 'Credenciais inválidas ou usuário inativo.',
            ];
        }

        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
            $upd->execute(['hash' => $newHash, 'id' => (int) $user['id']]);
        }

        $updLogin = $pdo->prepare('UPDATE users SET last_login_at = :now WHERE id = :id');
        $updLogin->execute(['now' => date('Y-m-d H:i:s'), 'id' => (int) $user['id']]);

        Session::regenerate();
        Session::set(self::USER_SESSION_KEY, (int) $user['id']);
        self::$cachedUser = null;
        self::$cachedPermissions = null;

        ActivityLogger::log('auth.login', 'user', (int) $user['id'], 'Login efetuado no painel administrativo.');

        return ['ok' => true, 'message' => 'Bem-vindo ao Painel Luxor.'];
    }

    public static function logout(): void
    {
        $uid = Session::get(self::USER_SESSION_KEY);
        if ($uid) {
            try {
                ActivityLogger::log('auth.logout', 'user', (int) $uid, 'Saída do painel administrativo.');
            } catch (\Throwable) {
                // ignora falha de log durante logout
            }
        }
        self::$cachedUser = null;
        self::$cachedPermissions = null;
        Session::destroy();
    }

    private static function recordAttempt(string $email, string $ip, bool $success): void
    {
        try {
            $pdo = Database::connection();
            $stmt = $pdo->prepare(
                'INSERT INTO login_attempts (email, ip_address, success, attempted_at)
                 VALUES (:email, :ip, :success, :now)'
            );
            $stmt->execute([
                'email' => $email,
                'ip' => $ip,
                'success' => $success ? 1 : 0,
                'now' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
            // não interrompe autenticação se tabela ainda não existir
        }
    }
}
