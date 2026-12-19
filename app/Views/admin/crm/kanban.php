<?php
use App\Core\Auth;

/** @var array $columns */
/** @var array $filters */
/** @var array $brokers */
/** @var array $statuses */
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div class="btn-group btn-group-sm">
    <a href="<?= url('/admin/crm') ?>" class="btn btn-warning text-dark fw-semibold"><i class="bi bi-kanban me-1"></i>Kanban</a>
    <a href="<?= url('/admin/crm/lista') ?>" class="btn btn-outline-light"><i class="bi bi-list-ul me-1"></i>Lista</a>
  </div>

  <div class="d-flex gap-2">
    <a href="<?= url('/admin/crm?unattended=1') ?>" class="btn btn-outline-danger btn-sm">
      <i class="bi bi-bell me-1"></i>Sem Atendimento
    </a>
    <?php if (Auth::can('crm.export')): ?>
    <a href="<?= url('/admin/relatorios/exportar-leads') ?>?formato=csv" class="btn btn-outline-light btn-sm">
      <i class="bi bi-filetype-csv me-1"></i>CSV
    </a>
    <?php endif; ?>
    <?php if (Auth::can('crm.create')): ?>
    <a href="<?= url('/admin/crm/leads/novo') ?>" class="btn btn-gold btn-sm">
      <i class="bi bi-plus-lg me-1"></i>Novo Lead
    </a>
    <?php endif; ?>
  </div>
</div>

<!-- Barra de Filtros CRM -->
<div class="admin-card mb-3 py-2">
  <form method="GET" action="<?= url('/admin/crm') ?>" class="row g-2 align-items-center">
    <div class="col-md-3">
      <input type="search" name="q" value="<?= e($filters['q']) ?>" class="form-control form-control-sm" placeholder="Buscar por nome, telefone, e-mail...">
    </div>
    <?php if (Auth::can('crm.view_all')): ?>
    <div class="col-md-2">
      <select name="broker_id" class="form-select form-select-sm">
        <option value="">Todos corretores</option>
        <option value="unassigned" <?= $filters['broker_id'] === 'unassigned' ? 'selected' : '' ?>>Sem corretor</option>
        <?php foreach ($brokers as $b): ?>
          <option value="<?= (int) $b['id'] ?>" <?= (string) $filters['broker_id'] === (string) $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>
    <div class="col-md-2">
      <select name="source" class="form-select form-select-sm">
        <option value="">Todas origens</option>
        <option value="captacao_proprietario" <?= $filters['source'] === 'captacao_proprietario' ? 'selected' : '' ?>>Quero Vender</option>
        <option value="imovel_detalhe" <?= $filters['source'] === 'imovel_detalhe' ? 'selected' : '' ?>>Interesse em Imóvel</option>
        <option value="avaliacao_imovel" <?= $filters['source'] === 'avaliacao_imovel' ? 'selected' : '' ?>>Avaliação</option>
        <option value="whatsapp" <?= $filters['source'] === 'whatsapp' ? 'selected' : '' ?>>WhatsApp</option>
        <option value="site_contato" <?= $filters['source'] === 'site_contato' ? 'selected' : '' ?>>Contato</option>
        <option value="cadastro_manual" <?= $filters['source'] === 'cadastro_manual' ? 'selected' : '' ?>>Manual</option>
      </select>
    </div>
    <div class="col-md-2">
      <input type="date" name="date_from" value="<?= e($filters['date_from']) ?>" class="form-control form-control-sm" title="De">
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-gold btn-sm flex-grow-1">Filtrar</button>
      <a href="<?= url('/admin/crm') ?>" class="btn btn-outline-secondary btn-sm">Limpar</a>
    </div>
  </form>
</div>

<p class="small text-secondary mb-2">
  <i class="bi bi-arrows-move text-warning me-1"></i>Arraste e solte os cartões entre as colunas para atualizar a etapa comercial em tempo real.
</p>

<!-- QUADRO KANBAN -->
<div class="kanban-board" id="luxorKanbanBoard">
  <?php foreach ($columns as $col): ?>
    <?php $st = $col['status']; $items = $col['leads']; ?>
    <div class="kanban-column">
      <div class="kanban-column-header" style="border-top: 3px solid <?= e($st['color']) ?>;">
        <span class="fw-semibold small text-white"><?= e($st['name']) ?></span>
        <span class="badge bg-dark border border-secondary kanban-count"><?= count($items) ?></span>
      </div>

      <div class="kanban-column-body" data-status-id="<?= (int) $st['id'] ?>">
        <?php foreach ($items as $lead): ?>
          <div class="kanban-card <?= !empty($lead['is_unattended']) ? 'unattended' : '' ?>" draggable="true" data-lead-id="<?= (int) $lead['id'] ?>">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
              <a href="<?= url('/admin/crm/leads/' . $lead['id']) ?>" class="text-white fw-semibold text-decoration-none">
                <?= e($lead['name']) ?>
              </a>
              <span class="small text-secondary">#<?= (int) $lead['id'] ?></span>
            </div>

            <div class="d-flex flex-wrap gap-1 mb-2">
              <span class="badge bg-dark text-warning border border-warning border-opacity-25" style="font-size:.66rem;">
                <?= e(lead_interest_label((string) $lead['interest_type'])) ?>
              </span>
              <span class="badge bg-secondary bg-opacity-25 text-light" style="font-size:.66rem;">
                <?= e(lead_source_label((string) $lead['source'])) ?>
              </span>
              <?php if (!empty($lead['is_unattended'])): ?>
                <span class="badge bg-danger" style="font-size:.66rem;">Sem atendimento</span>
              <?php endif; ?>
              <?php if (!empty($lead['is_demo'])): ?>
                <span class="badge" style="background:#7c3aed;font-size:.66rem;">DEMO</span>
              <?php endif; ?>
            </div>

            <?php if (!empty($lead['property_code'])): ?>
              <div class="small text-info mb-1"><i class="bi bi-building me-1"></i><?= e($lead['property_code']) ?></div>
            <?php elseif (!empty($lead['city_interest'])): ?>
              <div class="small text-secondary mb-1"><i class="bi bi-geo-alt me-1"></i><?= e($lead['city_interest']) ?><?= !empty($lead['neighborhood_interest']) ? ' • ' . e($lead['neighborhood_interest']) : '' ?></div>
            <?php endif; ?>

            <?php if (!empty($lead['estimated_value'])): ?>
              <div class="small fw-semibold text-warning mb-1"><?= e(format_money($lead['estimated_value'])) ?></div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top border-secondary border-opacity-25 small text-secondary">
              <span title="Corretor"><i class="bi bi-person me-1"></i><?= e($lead['broker_name'] ?: 'Sem corretor') ?></span>
              <div class="d-flex gap-2 align-items-center">
                <?php if ((int) ($lead['pending_tasks_count'] ?? 0) > 0): ?>
                  <span class="text-warning" title="Tarefas pendentes"><i class="bi bi-alarm"></i> <?= (int) $lead['pending_tasks_count'] ?></span>
                <?php endif; ?>
                <?php if (!empty($lead['whatsapp'])): ?>
                  <a href="<?= e(whatsapp_url($lead['whatsapp'], 'Olá ' . $lead['name'] . ', aqui é da Luxor Negócios Imobiliários.')) ?>" target="_blank" rel="noopener" class="text-success" title="WhatsApp">
                    <i class="bi bi-whatsapp"></i>
                  </a>
                <?php endif; ?>
              </div>
            </div>

            <!-- Seletor rápido por toque no iPhone/Mobile -->
            <div class="mt-2 d-lg-none">
              <select class="form-select form-select-sm kanban-mobile-stage" data-lead-id="<?= (int) $lead['id'] ?>" aria-label="Mover etapa">
                <?php foreach ($statuses as $optSt): ?>
                  <option value="<?= (int) $optSt['id'] ?>" <?= (int) $lead['status_id'] === (int) $optSt['id'] ? 'selected' : '' ?>>
                    Etapa: <?= e($optSt['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
