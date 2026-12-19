<?php
declare(strict_types=1);

/**
 * Utilitário CLI para definir/redefinir com segurança a senha de um usuário usando password_hash().
 * Uso: php scripts/set_password.php admin@imoveisluxor.com.br 'SuaSenhaForte@2026'
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Acesso permitido apenas via CLI.');
}

if ($argc < 3) {
    fwrite(STDERR, "Uso: php scripts/set_password.php <email> <nova_senha>\n");
    exit(1);
}

$email = strtolower(trim($argv[1]));
$newPassword = $argv[2];

if (strlen($newPassword) < 8) {
    fwrite(STDERR, "Erro: a senha deve ter no mínimo 8 caracteres.\n");
    exit(1);
}

define('LUXOR_ROOT', dirname(__DIR__));
require_once LUXOR_ROOT . '/app/Core/Autoloader.php';

use App\Core\Autoloader;
use App\Core\Database;
use App\Core\Env;

Autoloader::register(LUXOR_ROOT);
Env::load(LUXOR_ROOT . '/.env');
require_once LUXOR_ROOT . '/app/Core/Helpers.php';

Database::init(require LUXOR_ROOT . '/config/database.php');
$pdo = Database::connection();

$hash = password_hash($newPassword, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE email = :email');
$stmt->execute(['hash' => $hash, 'email' => $email]);

if ($stmt->rowCount() === 0) {
    fwrite(STDERR, "Nenhum usuário encontrado com o e-mail: {$email}\n");
    exit(1);
}

echo "Senha atualizada com sucesso para {$email}.\n";
