<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use PDO;

/**
 * Assistente de Instalação Segura para Plesk (/instalar).
 * Fica disponível APENAS enquanto o arquivo .env não existir ou o banco ainda não estiver instalado.
 * Após a instalação concluída, esta rota retorna automaticamente 404.
 */
class InstallController extends Controller
{
    public function index(array $params = []): void
    {
        if ($this->isAlreadyInstalled()) {
            $this->abort404();
        }

        $detectedUrl = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://')
            . ($_SERVER['HTTP_HOST'] ?? 'www.imoveisluxor.com.br');

        $this->render('install/index', [
            'detectedUrl' => $detectedUrl,
        ], null);
    }

    public function run(array $params = []): void
    {
        if ($this->isAlreadyInstalled()) {
            $this->abort404();
        }
        $this->verifyCsrfOrFail();

        $appUrl = rtrim(trim((string) ($_POST['app_url'] ?? '')), '/');
        $dbHost = trim((string) ($_POST['db_host'] ?? '127.0.0.1'));
        $dbPort = (int) ($_POST['db_port'] ?? 3306);
        $dbName = trim((string) ($_POST['db_database'] ?? ''));
        $dbUser = trim((string) ($_POST['db_username'] ?? ''));
        $dbPass = (string) ($_POST['db_password'] ?? '');
        $adminEmail = strtolower(trim((string) ($_POST['admin_email'] ?? 'admin@imoveisluxor.com.br')));
        $adminPass = (string) ($_POST['admin_password'] ?? '');

        if ($dbName === '' || $dbUser === '' || strlen($adminPass) < 8) {
            Session::setOld($_POST);
            Session::flash('error', 'Preencha banco de dados, usuário MySQL e uma senha de administrador com pelo menos 8 caracteres.');
            $this->redirect('/instalar');
        }

        try {
            $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
            $pdo = new PDO($dsn, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
            ]);

            // 1. Executa schema.sql e seed.sql
            $this->execSqlFile($pdo, LUXOR_ROOT . '/database/schema.sql');
            $this->execSqlFile($pdo, LUXOR_ROOT . '/database/seed.sql');

            // 2. Define a senha forte e e-mail do administrador
            $hash = password_hash($adminPass, PASSWORD_DEFAULT);
            $upd = $pdo->prepare('UPDATE users SET email = :email, password_hash = :hash WHERE id = 1');
            $upd->execute(['email' => $adminEmail, 'hash' => $hash]);

            // 3. Gera arquivo .env com chave aleatória segura
            $appKey = bin2hex(random_bytes(32));
            $isHttps = str_starts_with($appUrl, 'https://') ? 'true' : 'false';
            $envContent = implode("\n", [
                'APP_ENV=production',
                'APP_DEBUG=false',
                'APP_NAME="LUXOR — Negócios Imobiliários"',
                'APP_URL=' . $appUrl,
                'APP_TIMEZONE=America/Sao_Paulo',
                'APP_KEY=' . $appKey,
                'FORCE_HTTPS=' . $isHttps,
                '',
                'DB_DRIVER=mysql',
                'DB_HOST=' . $dbHost,
                'DB_PORT=' . $dbPort,
                'DB_DATABASE=' . $dbName,
                'DB_USERNAME=' . $dbUser,
                'DB_PASSWORD="' . str_replace('"', '\"', $dbPass) . '"',
                'DB_CHARSET=utf8mb4',
                '',
                'SESSION_NAME=LUXOR_SESSID',
                'SESSION_LIFETIME=7200',
                'LOGIN_MAX_ATTEMPTS=5',
                'LOGIN_LOCKOUT_MINUTES=15',
                '',
                'MAIL_ENABLED=true',
                'MAIL_FROM_ADDRESS=noreply@imoveisluxor.com.br',
                'MAIL_FROM_NAME="LUXOR Negócios Imobiliários"',
                'MAIL_ADMIN_NOTIFY=contato@imoveisluxor.com.br',
                'UPLOAD_MAX_SIZE_MB=8',
                'UPLOAD_CONVERT_WEBP=true',
                'UPLOAD_WEBP_QUALITY=82',
                '',
            ]);

            if (@file_put_contents(LUXOR_ROOT . '/.env', $envContent, LOCK_EX) === false) {
                throw new \RuntimeException('Banco instalado, mas sem permissão para gravar o arquivo .env na raiz.');
            }
            @chmod(LUXOR_ROOT . '/.env', 0600);

            Session::flash('success', 'Sistema LUXOR instalado com sucesso! Faça login com o e-mail e a senha que você acabou de definir.');
            $this->redirect('/admin/login');
        } catch (\Throwable $e) {
            Session::setOld($_POST);
            Session::flash('error', 'Erro na instalação: ' . $e->getMessage());
            $this->redirect('/instalar');
        }
    }

    private function isAlreadyInstalled(): bool
    {
        if (!is_file(LUXOR_ROOT . '/.env')) {
            return false;
        }
        try {
            $pdo = Database::connection();
            $cnt = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
            return $cnt > 0;
        } catch (\Throwable) {
            return false;
        }
    }

    private function execSqlFile(PDO $pdo, string $filePath): void
    {
        $sql = file_get_contents($filePath);
        if ($sql === false) {
            throw new \RuntimeException('Arquivo SQL não encontrado: ' . basename($filePath));
        }

        // Separa instruções SQL respeitando strings entre aspas simples
        $statements = [];
        $buffer = '';
        $inSingle = false;
        $len = strlen($sql);

        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            $prev = $i > 0 ? $sql[$i - 1] : '';

            // Ignora comentários de linha --
            if (!$inSingle && $ch === '-' && ($i + 1 < $len) && $sql[$i + 1] === '-') {
                while ($i < $len && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }

            if ($ch === "'" && $prev !== '\\') {
                $inSingle = !$inSingle;
            }

            if (!$inSingle && $ch === ';') {
                $stmt = trim($buffer);
                if ($stmt !== '') {
                    $statements[] = $stmt;
                }
                $buffer = '';
            } else {
                $buffer .= $ch;
            }
        }
        $tail = trim($buffer);
        if ($tail !== '') {
            $statements[] = $tail;
        }

        foreach ($statements as $statement) {
            $pdo->exec($statement);
        }
    }
}
