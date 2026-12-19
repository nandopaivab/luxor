<?php
declare(strict_types=1);

/**
 * Script CLI de rotina de manutenção (Cron no Plesk):
 * - Limpa tentativas antigas de login (> 30 dias)
 * - Registra resumo de leads sem atendimento no log para monitoramento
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
use App\Models\LeadModel;

Autoloader::register(LUXOR_ROOT);
Env::load(LUXOR_ROOT . '/.env');
require_once LUXOR_ROOT . '/app/Core/Helpers.php';

Database::init(require LUXOR_ROOT . '/config/database.php');
$pdo = Database::connection();

// Limpeza de logs de tentativas de login com mais de 30 dias
$cutoff = date('Y-m-d H:i:s', strtotime('-30 days'));
$stmt = $pdo->prepare('DELETE FROM login_attempts WHERE attempted_at < :cutoff');
$stmt->execute(['cutoff' => $cutoff]);
$cleaned = $stmt->rowCount();

// Verifica leads sem atendimento
$unattended = LeadModel::filter(['unattended' => '1']);
echo sprintf("[%s] Cron Luxor OK | Tentativas limpas: %d | Leads sem atendimento: %d\n", date('Y-m-d H:i:s'), $cleaned, count($unattended));
