<?php
declare(strict_types=1);

/**
 * Fallback seguro para hospedagens Plesk cujo Document Root aponta para /httpdocs.
 * O ideal continua sendo configurar o Document Root para /httpdocs/public.
 */
require __DIR__ . '/public/index.php';
