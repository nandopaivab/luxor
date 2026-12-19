<?php
declare(strict_types=1);

use App\Core\Env;

return [
    'name' => Env::get('APP_NAME', 'LUXOR — Negócios Imobiliários'),
    'env' => Env::get('APP_ENV', 'production'),
    'debug' => Env::bool('APP_DEBUG', false),
    'url' => rtrim((string) Env::get('APP_URL', 'https://www.imoveisluxor.com.br'), '/'),
    'timezone' => Env::get('APP_TIMEZONE', 'America/Sao_Paulo'),
    'key' => Env::get('APP_KEY', 'luxor-change-this-key-in-env'),
    'force_https' => Env::bool('FORCE_HTTPS', false),

    'session' => [
        'name' => Env::get('SESSION_NAME', 'LUXOR_SESSID'),
        'lifetime' => (int) Env::get('SESSION_LIFETIME', '7200'),
    ],

    'security' => [
        'login_max_attempts' => (int) Env::get('LOGIN_MAX_ATTEMPTS', '5'),
        'login_lockout_minutes' => (int) Env::get('LOGIN_LOCKOUT_MINUTES', '15'),
    ],

    'mail' => [
        'enabled' => Env::bool('MAIL_ENABLED', false),
        'from_address' => Env::get('MAIL_FROM_ADDRESS', 'noreply@imoveisluxor.com.br'),
        'from_name' => Env::get('MAIL_FROM_NAME', 'LUXOR Negócios Imobiliários'),
        'admin_notify' => Env::get('MAIL_ADMIN_NOTIFY', 'contato@imoveisluxor.com.br'),
        'smtp_host' => Env::get('MAIL_SMTP_HOST', ''),
        'smtp_port' => (int) Env::get('MAIL_SMTP_PORT', '587'),
        'smtp_encryption' => Env::get('MAIL_SMTP_ENCRYPTION', 'tls'),
        'smtp_user' => Env::get('MAIL_SMTP_USER', ''),
        'smtp_pass' => Env::get('MAIL_SMTP_PASS', ''),
    ],

    'uploads' => [
        'max_size_bytes' => ((int) Env::get('UPLOAD_MAX_SIZE_MB', '8')) * 1024 * 1024,
        'convert_webp' => Env::bool('UPLOAD_CONVERT_WEBP', true),
        'webp_quality' => (int) Env::get('UPLOAD_WEBP_QUALITY', '82'),
        'allowed_mimes' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ],
    ],
];
