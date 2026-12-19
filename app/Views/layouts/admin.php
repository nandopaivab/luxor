<?php
use App\Core\Auth;

/** @var array $authUser */
/** @var array $flashes */
/** @var string $content */
/** @var string $pageTitle */
/** @var string $currentPath */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= e($pageTitle ?? 'Painel Administrativo') ?> | LUXOR Admin</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <meta name="theme-color" content="#09090c">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="LUXOR CRM">
  <link rel="manifest" href="<?= asset('/admin-manifest.webmanifest') ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= asset('/assets/img/app-icon-180.png') ?>">
  <link rel="icon" type="image/png" href="<?= asset('/assets/img/favicon.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= asset('/assets/css/admin.css') ?>?v=202604" rel="stylesheet">
</head>
<body class="luxor-admin-body">
  <div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
      <div class="admin-brand">
        <img src="<?= asset('/assets/img/logo-symbol.png') ?>" alt="Luxor" style="height:34px;width:auto;">
        <div class="lh-1">
          <div class="fw-bold text-white" style="letter-spacing:.18em;">LUXOR</div>
          <small style="color:var(--adm-gold);font-size:.64rem;letter-spacing:.16em;">PAINEL & CRM</small>
        </div>
      </div>

      <nav class="admin-nav">
        <div class="admin-nav-label">Principal</div>
        <a href="<?= url('/admin') ?>" class="nav-link <?= $currentPath === '/admin' ? 'active' : '' ?>">
          <i class="bi bi-speedometer2"></i> Indicadores
        </a>

        <?php if (Auth::can('properties.view')): ?>
        <div class="admin-nav-label">Imóveis</div>
        <a href="<?= url('/admin/imoveis') ?>" class="nav-link <?= str_starts_with($currentPath, '/admin/imoveis') ? 'active' : '' ?>">
          <i class="bi bi-buildings"></i> Gerenciar Imóveis
        </a>
        <?php endif; ?>

        <?php if (Auth::can('crm.view_all') || Auth::can('crm.view_own')): ?>
        <div class="admin-nav-label">CRM & Leads</div>
        <a href="<?= url('/admin/crm') ?>" class="nav-link <?= $currentPath === '/admin/crm' ? 'active' : '' ?>">
          <i class="bi bi-kanban"></i> Funil Kanban
        </a>
        <a href="<?= url('/admin/crm/lista') ?>" class="nav-link <?= str_starts_with($currentPath, '/admin/crm/lista') || str_starts_with($currentPath, '/admin/crm/leads') ? 'active' : '' ?>">
          <i class="bi bi-people"></i> Lista de Leads
        </a>
        <?php endif; ?>

        <?php if (Auth::can('reports.view')): ?>
        <div class="admin-nav-label">Inteligência</div>
        <a href="<?= url('/admin/relatorios') ?>" class="nav-link <?= str_starts_with($currentPath, '/admin/relatorios') ? 'active' : '' ?>">
          <i class="bi bi-bar-chart-line"></i> Relatórios & Exportação
        </a>
        <?php endif; ?>

        <?php if (Auth::can('pages.manage') || Auth::can('users.manage') || Auth::can('settings.manage')): ?>
        <div class="admin-nav-label">Administração</div>
        <?php endif; ?>

        <?php if (Auth::can('pages.manage')): ?>
        <a href="<?= url('/admin/paginas') ?>" class="nav-link <?= str_starts_with($currentPath, '/admin/paginas') ? 'active' : '' ?>">
          <i class="bi bi-file-earmark-richtext"></i> Páginas, SEO & 301
        </a>
        <?php endif; ?>

        <?php if (Auth::can('users.manage')): ?>
        <a href="<?= url('/admin/usuarios') ?>" class="nav-link <?= str_starts_with($currentPath, '/admin/usuarios') ? 'active' : '' ?>">
          <i class="bi bi-person-badge"></i> Usuários & Corretores
        </a>
        <?php endif; ?>

        <?php if (Auth::can('logs.view')): ?>
        <a href="<?= url('/admin/logs') ?>" class="nav-link <?= str_starts_with($currentPath, '/admin/logs') ? 'active' : '' ?>">
          <i class="bi bi-journal-text"></i> Logs de Auditoria
        </a>
        <?php endif; ?>

        <?php if (Auth::can('settings.manage')): ?>
        <a href="<?= url('/admin/configuracoes') ?>" class="nav-link <?= str_starts_with($currentPath, '/admin/configuracoes') ? 'active' : '' ?>">
          <i class="bi bi-gear"></i> Configurações & Backup
        </a>
        <?php endif; ?>
      </nav>

      <div class="p-3 border-top" style="border-color:var(--adm-border) !important;">
        <a href="<?= url('/') ?>" target="_blank" class="btn btn-outline-light btn-sm w-100 mb-2">
          <i class="bi bi-box-arrow-up-right me-1"></i>Ver Site Público
        </a>
        <form action="<?= url('/admin/logout') ?>" method="POST">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-outline-danger btn-sm w-100">
            <i class="bi bi-box-arrow-right me-1"></i>Sair
          </button>
        </form>
      </div>
    </aside>

    <!-- Conteúdo Principal -->
    <div class="admin-main">
      <header class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
          <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" id="adminSidebarToggle">
            <i class="bi bi-list"></i>
          </button>
          <h1 class="h5 mb-0 text-white fw-semibold"><?= e($pageTitle ?? 'Painel Luxor') ?></h1>
        </div>

        <div class="d-flex align-items-center gap-3">
          <div class="text-end d-none sm-block d-sm-block">
            <div class="small fw-semibold text-white lh-1"><?= e($authUser['name'] ?? '') ?></div>
            <small style="color:var(--adm-gold);"><?= e($authUser['role_name'] ?? '') ?></small>
          </div>
          <a href="<?= url('/admin/minha-senha') ?>" class="btn btn-outline-warning btn-sm" title="Alterar minha senha">
            <i class="bi bi-key"></i>
          </a>
        </div>
      </header>

      <main class="admin-content">
        <!-- Dica de Instalação PWA no iPhone (exibida apenas no iOS Safari antes de instalar) -->
        <div id="iosInstallHint" class="alert alert-dark border border-warning border-opacity-50 d-none align-items-center justify-content-between gap-2 py-2 small mb-3">
          <div>
            <i class="bi bi-phone text-warning me-1"></i>
            <strong>Instalar App no iPhone:</strong> toque em <i class="bi bi-box-arrow-up text-warning"></i> <strong>Compartilhar</strong> e depois em <strong>Adicionar à Tela de Início</strong>.
          </div>
          <button type="button" class="btn-close btn-close-white btn-sm" id="dismissIosHint" aria-label="Fechar"></button>
        </div>

        <?php if (!empty($authUser['uses_default_password'])): ?>
          <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
              <i class="bi bi-shield-exclamation me-2"></i>
              <strong>Alerta de Segurança:</strong> Você está utilizando a senha inicial de implantação. Altere sua senha agora mesmo antes de publicar em produção.
            </div>
            <a href="<?= url('/admin/minha-senha') ?>" class="btn btn-dark btn-sm">Alterar Senha Agora</a>
          </div>
        <?php endif; ?>

        <?php if (!empty($flashes)): ?>
          <?php foreach ($flashes as $type => $messages): ?>
            <?php $bsType = $type === 'error' ? 'danger' : $type; ?>
            <?php foreach ($messages as $msg): ?>
              <div class="alert alert-<?= e($bsType) ?> alert-dismissible fade show py-2" role="alert">
                <?= e($msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
              </div>
            <?php endforeach; ?>
          <?php endforeach; ?>
        <?php endif; ?>

        <?= $content ?>
      </main>
    </div>
  </div>

  <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>

  <!-- Tab Bar Nativa Mobile (iPhone / Smartphones) -->
  <nav class="admin-mobile-tabbar d-lg-none" aria-label="Navegação rápida mobile">
    <a href="<?= url('/admin') ?>" class="<?= $currentPath === '/admin' ? 'active' : '' ?>">
      <i class="bi bi-speedometer2"></i><span>Início</span>
    </a>
    <a href="<?= url('/admin/crm') ?>" class="<?= str_starts_with($currentPath, '/admin/crm') ? 'active' : '' ?>">
      <i class="bi bi-kanban"></i><span>CRM</span>
    </a>
    <a href="<?= url('/admin/imoveis') ?>" class="<?= str_starts_with($currentPath, '/admin/imoveis') ? 'active' : '' ?>">
      <i class="bi bi-buildings"></i><span>Imóveis</span>
    </a>
    <?php if (Auth::can('crm.create')): ?>
    <a href="<?= url('/admin/crm/leads/novo') ?>">
      <i class="bi bi-plus-circle-fill text-warning"></i><span>+ Lead</span>
    </a>
    <?php endif; ?>
    <button type="button" id="adminTabbarMenuBtn">
      <i class="bi bi-grid"></i><span>Menu</span>
    </button>
  </nav>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script src="<?= asset('/assets/js/admin.js') ?>?v=202604"></script>
</body>
</html>
