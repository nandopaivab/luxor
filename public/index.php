<?php
declare(strict_types=1);

define('LUXOR_ROOT', dirname(__DIR__));

require_once LUXOR_ROOT . '/app/Core/Autoloader.php';

use App\Core\Autoloader;
use App\Core\Database;
use App\Core\Env;
use App\Core\Router;
use App\Core\Session;

Autoloader::register(LUXOR_ROOT);
Env::load(LUXOR_ROOT . '/.env');
require_once LUXOR_ROOT . '/app/Core/Helpers.php';

$appConfig = require LUXOR_ROOT . '/config/app.php';
$dbConfig = require LUXOR_ROOT . '/config/database.php';

date_default_timezone_set((string) ($appConfig['timezone'] ?? 'America/Sao_Paulo'));

if (!empty($appConfig['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
    ini_set('log_errors', '1');
    ini_set('error_log', LUXOR_ROOT . '/storage/logs/php-error.log');
}

// Redirecionamento HTTPS forçado quando habilitado no .env
if (!empty($appConfig['force_https']) && PHP_SAPI !== 'cli') {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443)
        || (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
    if (!$isHttps && !empty($_SERVER['HTTP_HOST'])) {
        $target = 'https://' . $_SERVER['HTTP_HOST'] . ($_SERVER['REQUEST_URI'] ?? '/');
        header('Location: ' . $target, true, 301);
        exit;
    }
}

// Cabeçalhos de segurança defensivos
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

Database::init($dbConfig);
Session::start($appConfig['session'] ?? []);
capture_utm();

// Compatibilidade para rotas legais com slug automático
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$legalSlugs = ['/politica-de-privacidade', '/politica-de-cookies', '/termos-de-uso'];

$router = new Router();
require LUXOR_ROOT . '/config/routes.php';

try {
    if (in_array(rtrim($requestPath, '/'), $legalSlugs, true) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        $ctrl = new \App\Controllers\SiteController();
        $ctrl->legal(['slug' => ltrim(rtrim($requestPath, '/'), '/')]);
    } else {
        $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
    }
} catch (\Throwable $e) {
    error_log('[LUXOR UNCAUGHT] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if (!empty($appConfig['debug'])) {
        echo '<pre style="background:#111;color:#f88;padding:20px;">' . e($e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>';
    } else {
        echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Erro temporário | LUXOR</title></head><body style="background:#0a0a0d;color:#f8f6f2;font-family:sans-serif;text-align:center;padding:60px;"><h1>LUXOR — Negócios Imobiliários</h1><p>Ocorreu uma instabilidade temporária. Tente novamente em instantes ou contate nossa equipe.</p></body></html>';
    }
}
