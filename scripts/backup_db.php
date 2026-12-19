<?php
declare(strict_types=1);

/**
 * Script CLI para backup agendado via Cron no Plesk.
 * Uso no Plesk (Tarefas Agendadas):
 *   /opt/plesk/php/8.2/bin/php /var/www/vhosts/SEU_DOMINIO/httpdocs/scripts/backup_db.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Acesso permitido apenas via CLI.');
}

define('LUXOR_ROOT', dirname(__DIR__));
require_once LUXOR_ROOT . '/app/Core/Autoloader.php';

use App\Core\Autoloader;
use App\Core\Database;
use App\Core\Env;
use App\Services\BackupService;

Autoloader::register(LUXOR_ROOT);
Env::load(LUXOR_ROOT . '/.env');
require_once LUXOR_ROOT . '/app/Core/Helpers.php';

$dbConfig = require LUXOR_ROOT . '/config/database.php';
Database::init($dbConfig);

$info = BackupService::generateSqlDump();
echo "[LUXOR BACKUP] Gerado com sucesso: {$info['filename']} (" . round($info['size'] / 1024, 1) . " KB)\n";

// Retenção automática: mantém os últimos 14 backups
$backups = BackupService::listBackups();
if (count($backups) > 14) {
    foreach (array_slice($backups, 14) as $old) {
        @unlink(LUXOR_ROOT . '/storage/backups/' . $old['filename']);
    }
}
