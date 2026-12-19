<?php
/** @var array $flashes */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Acesso Administrativo | LUXOR Negócios Imobiliários</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#09090c">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="LUXOR CRM">
  <link rel="manifest" href="<?= asset('/admin-manifest.webmanifest') ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= asset('/assets/img/app-icon-180.png') ?>">
  <link rel="icon" type="image/png" href="<?= asset('/assets/img/favicon.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= asset('/assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body class="luxor-admin-body d-flex align-items-center justify-content-center min-vh-100 p-3">
  <div class="admin-card p-4 p-md-5 w-100" style="max-width:430px;">
    <div class="text-center mb-4">
      <img src="<?= asset('/assets/img/logo-full.png') ?>" alt="Luxor" height="82" class="mb-3">
      <h1 class="h4 text-white mb-1">Painel Administrativo & CRM</h1>
      <p class="small text-secondary mb-0">LUXOR — Negócios Imobiliários</p>
    </div>

    <?php if (!empty($flashes)): ?>
      <?php foreach ($flashes as $type => $messages): ?>
        <?php $bsType = $type === 'error' ? 'danger' : $type; ?>
        <?php foreach ($messages as $msg): ?>
          <div class="alert alert-<?= e($bsType) ?> py-2 small"><?= e($msg) ?></div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    <?php endif; ?>

    <form action="<?= url('/admin/login') ?>" method="POST">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="email" class="form-label small text-secondary">E-mail de acesso</label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" class="form-control" required autofocus placeholder="admin@imoveisluxor.com.br">
      </div>
      <div class="mb-4">
        <label for="password" class="form-label small text-secondary">Senha</label>
        <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-gold w-100 py-2">
        <i class="bi bi-shield-lock me-1"></i>Entrar no Painel
      </button>
    </form>

    <div class="text-center mt-4">
      <a href="<?= url('/') ?>" class="small text-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar ao site público</a>
    </div>
  </div>
</body>
</html>
