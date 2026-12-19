<?php
/** @var string $detectedUrl */
/** @var array $flashes */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instalação Plesk | LUXOR Negócios Imobiliários</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/png" href="<?= asset('/assets/img/favicon.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= asset('/assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body class="luxor-admin-body d-flex align-items-center justify-content-center min-vh-100 p-3">
  <div class="admin-card p-4 p-md-5 w-100" style="max-width:620px;">
    <div class="text-center mb-4">
      <img src="<?= asset('/assets/img/logo-full.png') ?>" alt="Luxor" height="78" class="mb-3">
      <h1 class="h4 text-white mb-1">Assistente de Instalação — LUXOR</h1>
      <p class="small text-secondary mb-0">Conecte seu banco MySQL do Plesk para ativar o CRM, Imóveis e Painel Administrativo.</p>
    </div>

    <?php if (!empty($flashes)): ?>
      <?php foreach ($flashes as $type => $messages): ?>
        <?php $bsType = $type === 'error' ? 'danger' : $type; ?>
        <?php foreach ($messages as $msg): ?>
          <div class="alert alert-<?= e($bsType) ?> py-2 small"><?= e($msg) ?></div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST" action="<?= url('/instalar') ?>">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label small text-warning">URL do Site</label>
          <input type="url" name="app_url" value="<?= e(old('app_url', $detectedUrl)) ?>" class="form-control" required>
        </div>
        <div class="col-md-8">
          <label class="form-label small">Host MySQL (no Plesk geralmente é localhost ou 127.0.0.1)</label>
          <input type="text" name="db_host" value="<?= e(old('db_host', '127.0.0.1')) ?>" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label small">Porta</label>
          <input type="number" name="db_port" value="<?= e(old('db_port', '3306')) ?>" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small">Nome do Banco de Dados (criado no Plesk) *</label>
          <input type="text" name="db_database" value="<?= e(old('db_database')) ?>" class="form-control" required placeholder="ex: luxor_imobiliaria">
        </div>
        <div class="col-md-6">
          <label class="form-label small">Usuário do Banco MySQL *</label>
          <input type="text" name="db_username" value="<?= e(old('db_username')) ?>" class="form-control" required>
        </div>
        <div class="col-12">
          <label class="form-label small">Senha do Banco MySQL *</label>
          <input type="password" name="db_password" class="form-control" required>
        </div>

        <div class="col-12 pt-3 border-top border-secondary border-opacity-25">
          <h2 class="h6 text-warning text-uppercase mb-1">Acesso do Administrador do Painel</h2>
        </div>
        <div class="col-md-6">
          <label class="form-label small">E-mail do Administrador *</label>
          <input type="email" name="admin_email" value="<?= e(old('admin_email', 'admin@imoveisluxor.com.br')) ?>" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small">Nova Senha do Painel (mín. 8 caracteres) *</label>
          <input type="password" name="admin_password" class="form-control" required minlength="8">
        </div>
        <div class="col-12 pt-2">
          <button type="submit" class="btn btn-gold w-100 py-2">Instalar Banco de Dados e Ativar Sistema</button>
        </div>
      </div>
    </form>
  </div>
</body>
</html>
