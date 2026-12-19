<?php
use App\Core\Auth;

/** @var array $leads */
/** @var array $filters */
/** @var array $brokers */
/** @var array $statuses */
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div class="btn-group btn-group-sm">
    <a href="<?= url('/admin/crm') ?>" class="btn btn-outline-light"><i class="bi bi-kanban me-1"></i>Kanban</a>
    <a href="<?= url('/admin/crm/lista') ?>" class="btn btn-warning text-dark fw-semibold"><i class="bi bi-list-ul me-1"></i>Lista</a>
  </div>
  <div class="d-flex gap-2">
    <?php if (Auth::can('crm.export')): ?>
      <a href="<?= url('/admin/relatorios/exportar-leads') ?>?formato=csv" class="btn btn-outline-light btn-sm"><i class="bi bi-filetype-csv me-1"></i>Exportar CSV</a>
      <a href="<?= url('/admin/relatorios/exportar-leads') ?>?formato=excel" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Exportar Excel</a>
    <?php endif; ?>
    <?php if (Auth::can('crm.create')): ?>
      <a href="<?= url('/admin/crm/leads/novo') ?>" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg me-1"></i>Novo Lead</a>
    <?php endif; ?>
  </div>
</div>

<!-- Filtros -->
<div class="admin-card mb-4">
  <form method="GET" action="<?= url('/admin/crm/lista') ?>" class="row g-2 align-items-end">
    <div class="col-md-3">
      <label class="form-label small text-secondary mb-1">Nome, telefone ou e-mail</label>
      <input type="search" name="q" value="<?= e($filters['q']) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-md-2">
      <label class="form-label small text-secondary mb-1">Etapa</label>
      <select name="status_id" class="form-select form-select-sm">
        <option value="">Todas</option>
        <?php foreach ($statuses as $st): ?>
          <option value="<?= (int) $st['id'] ?>" <?= (string) $filters['status_id'] === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label small text-secondary mb-1">Origem</label>
      <select name="source" class="form-select form-select-sm">
        <option value="">Todas</option>
        <option value="captacao_proprietario" <?= $filters['source'] === 'captacao_proprietario' ? 'selected' : '' ?>>Quero Vender</option>
        <option value="imovel_detalhe" <?= $filters['source'] === 'imovel_detalhe' ? 'selected' : '' ?>>Interesse em Imóvel</option>
        <option value="avaliacao_imovel" <?= $filters['source'] === 'avaliacao_imovel' ? 'selected' : '' ?>>Avaliação</option>
        <option value="whatsapp" <?= $filters['source'] === 'whatsapp' ? 'selected' : '' ?>>WhatsApp</option>
        <option value="site_contato" <?= $filters['source'] === 'site_contato' ? 'selected' : '' ?>>Contato</option>
        <option value="cadastro_manual" <?= $filters['source'] === 'cadastro_manual' ? 'selected' : '' ?>>Manual</option>
      </select>
    </div>
    <?php if (Auth::can('crm.view_all')): ?>
    <div class="col-md-2">
      <label class="form-label small text-secondary mb-1">Corretor</label>
      <select name="broker_id" class="form-select form-select-sm">
        <option value="">Todos</option>
        <option value="unassigned" <?= $filters['broker_id'] === 'unassigned' ? 'selected' : '' ?>>Não atribuído</option>
        <?php foreach ($brokers as $b): ?>
          <option value="<?= (int) $b['id'] ?>" <?= (string) $filters['broker_id'] === (string) $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-gold btn-sm flex-grow-1">Filtrar</button>
      <a href="<?= url('/admin/crm/lista') ?>" class="btn btn-outline-secondary btn-sm">Limpar</a>
    </div>
  </form>
</div>

<!-- Tabela -->
<div class="admin-card">
  <div class="table-responsive">
    <table class="table admin-table align-middle mb-0">
      <thead>
        <tr>
          <th># / Cliente</th>
          <th>Contato</th>
          <th>Interesse / Origem / UTM</th>
          <th>Etapa</th>
          <th>Corretor</th>
          <th>Entrada</th>
          <th class="text-end">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($leads as $l): ?>
          <tr>
            <td>
              <strong><?= e($l['name']) ?></strong>
              <?php if (!empty($l['is_unattended'])): ?><span class="badge bg-danger ms-1">Sem atendimento</span><?php endif; ?>
              <?php if (!empty($l['is_demo'])): ?><span class="badge ms-1" style="background:#7c3aed;">DEMO</span><?php endif; ?>
              <?php if (!empty($l['estimated_value'])): ?>
                <div class="small text-warning"><?= e(format_money($l['estimated_value'])) ?></div>
              <?php endif; ?>
            </td>
            <td class="small">
              <div><?= e($l['phone'] ?: '—') ?></div>
              <div class="text-secondary"><?= e($l['email'] ?: '') ?></div>
            </td>
            <td class="small">
              <div><?= e(lead_interest_label((string) $l['interest_type'])) ?></div>
              <div class="text-secondary"><?= e(lead_source_label((string) $l['source'])) ?>
                <?php if (!empty($l['utm_source'])): ?> • UTM: <?= e($l['utm_source']) ?><?php endif; ?>
              </div>
            </td>
            <td>
              <span class="badge" style="background:<?= e($l['status_color']) ?>;color:#0a0a0d;"><?= e($l['status_name']) ?></span>
            </td>
            <td class="small"><?= e($l['broker_name'] ?: 'Não atribuído') ?></td>
            <td class="small text-secondary"><?= e(format_date_br($l['created_at'], true)) ?></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <?php if (!empty($l['whatsapp'])): ?>
                  <a href="<?= e(whatsapp_url($l['whatsapp'], 'Olá ' . $l['name'] . ', aqui é da Luxor Negócios Imobiliários.')) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                <?php endif; ?>
                <a href="<?= url('/admin/crm/leads/' . $l['id']) ?>" class="btn btn-outline-warning btn-sm">Abrir</a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
