<?php
declare(strict_types=1);

/**
 * Teste de Fumaça Pós-Instalação no Plesk (PHP 8.2+ / MySQL 8).
 * Execute via SSH no Plesk após configurar .env e importar database/schema.sql + seed.sql:
 *   /opt/plesk/php/8.2/bin/php tests/smoke_test.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Execute via CLI.');
}

define('LUXOR_ROOT', dirname(__DIR__));
require_once LUXOR_ROOT . '/app/Core/Autoloader.php';

use App\Core\Autoloader;
use App\Core\Database;
use App\Core\Env;
use App\Models\LeadModel;
use App\Models\PageModel;
use App\Models\PropertyModel;
use App\Models\SettingModel;
use App\Models\UserModel;

Autoloader::register(LUXOR_ROOT);
Env::load(LUXOR_ROOT . '/.env');
require_once LUXOR_ROOT . '/app/Core/Helpers.php';

echo "=== LUXOR SMOKE TEST (PHP " . PHP_VERSION . ") ===\n";

$extensions = ['pdo', 'pdo_mysql', 'mbstring', 'fileinfo', 'gd', 'json', 'openssl'];
foreach ($extensions as $ext) {
    $loaded = extension_loaded($ext);
    echo sprintf("  [%s] Extensão PHP: %s\n", $loaded ? 'OK' : 'FALHA', $ext);
}

Database::init(require LUXOR_ROOT . '/config/database.php');
$pdo = Database::connection();
echo "  [OK] Conexão PDO ativa (" . Database::driver() . ")\n";

$settings = SettingModel::allAssoc();
echo "  [OK] Configurações carregadas: " . count($settings) . " chaves\n";

$props = PropertyModel::search([], 1, 50, true);
echo "  [OK] Imóveis publicados: " . $props['total'] . "\n";

$pages = PageModel::all();
echo "  [OK] Páginas cadastradas: " . count($pages) . "\n";

$users = UserModel::all();
echo "  [OK] Usuários cadastrados: " . count($users) . "\n";

$kanban = LeadModel::kanbanBoard();
echo "  [OK] Colunas Kanban CRM: " . count($kanban) . "\n";

echo "=== AMBIENTE PRONTO PARA OPERAÇÃO ===\n";
