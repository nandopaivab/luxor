<?php
use App\Core\Auth;

/** @var string $period */
/** @var string $dateFrom */
/** @var string $dateTo */
/** @var array $propertyStats */
/** @var array $leadMetrics */
/** @var array $upcomingTasks */
/** @var array $recentLeads */

$kpi = $leadMetrics['kpi'];
?>

<!-- Filtro de Período -->
<div class="admin-card mb-4">
  <form method="GET" action="<?= url('/admin') ?>" class="row g-2 align-items-end">
    <div class="col-md-3">
      <label class="form-label small text-secondary mb-1">Período rápido</label>
      <select name="periodo" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="7d" <?= $period === '7d' ? 'selected' : '' ?>>Últimos 7 dias</option>
        <option value="30d" <?= $period === '30d' ? 'selected' : '' ?>>Últimos 30 dias</option>
        <option value="90d" <?= $period === '90d' ? 'selected' : '' ?>>Últimos 90 dias</option>
        <option value="365d" <?= $period === '365d' ? 'selected' : '' ?>>Últimos 12 meses</option>
        <option value="all" <?= $period === 'all' ? 'selected' : '' ?>>Todo o período</option>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label small text-secondary mb-1">Data inicial</label>
      <input type="date" name="de" value="<?= e($dateFrom) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-md-3">
      <label class="form-label small text-secondary mb-1">Data final</label>
      <input type="date" name="ate" value="<?= e($dateTo) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-gold btn-sm flex-grow-1">Aplicar</button>
      <?php if (Auth::can('crm.export')): ?>
      <a href="<?= url('/admin/relatorios/exportar-leads') ?>?formato=csv&de=<?= e($dateFrom) ?>&ate=<?= e($dateTo) ?>" class="btn btn-outline-light btn-sm" title="Exportar CSV">
        <i class="bi bi-download"></i>
      </a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- KPIs de Imóveis -->
<div class="row g-3 mb-3">
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-label">Imóveis Cadastrados</div>
      <div class="kpi-value mt-1"><?= (int) ($propertyStats['total'] ?? 0) ?></div>
      <small class="text-secondary">Ativos no catálogo</small>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-label">Imóveis Publicados</div>
      <div class="kpi-value mt-1 text-warning"><?= (int) ($propertyStats['published'] ?? 0) ?></div>
      <small class="text-secondary">Visíveis no site público</small>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-label">Imóveis Disponíveis</div>
      <div class="kpi-value mt-1 text-success"><?= (int) ($propertyStats['available'] ?? 0) ?></div>
      <small class="text-secondary">Prontos para negociação</small>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-label">Imóveis Vendidos</div>
      <div class="kpi-value mt-1 text-info"><?= (int) ($propertyStats['sold'] ?? 0) ?></div>
      <small class="text-secondary"><?= (int) ($propertyStats['reserved'] ?? 0) ?> reservado(s)</small>
    </div>
  </div>
</div>

<!-- KPIs de CRM / Leads -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-4 col-xl-2">
    <div class="kpi-card">
      <div class="kpi-label">Total de Leads</div>
      <div class="kpi-value mt-1"><?= (int) ($kpi['total_leads'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl-2">
    <div class="kpi-card">
      <div class="kpi-label">Novos Leads</div>
      <div class="kpi-value mt-1 text-warning"><?= (int) ($kpi['new_leads'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl-2">
    <div class="kpi-card">
      <div class="kpi-label">Em Atendimento</div>
      <div class="kpi-value mt-1 text-info"><?= (int) ($kpi['in_progress'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl-2">
    <div class="kpi-card">
      <div class="kpi-label">Visitas Agendadas</div>
      <div class="kpi-value mt-1" style="color:#a78bfa;"><?= (int) ($kpi['visits_scheduled'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl-2">
    <div class="kpi-card">
      <div class="kpi-label">Em Negociação</div>
      <div class="kpi-value mt-1" style="color:#fb923c;"><?= (int) ($kpi['in_negotiation'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl-2">
    <div class="kpi-card">
      <div class="kpi-label">Convertidos / Taxa</div>
      <div class="kpi-value mt-1 text-success">
        <?= (int) ($kpi['converted'] ?? 0) ?>
        <span class="fs-6 fw-normal text-secondary">(<?= number_format((float) ($kpi['conversion_rate'] ?? 0), 1, ',', '.') ?>%)</span>
      </div>
    </div>
  </div>
</div>

<?php if ((int) ($kpi['unattended'] ?? 0) > 0): ?>
<div class="alert alert-danger d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <div>
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    Existem <strong><?= (int) $kpi['unattended'] ?> lead(s) sem atendimento</strong> aguardando primeiro contato!
  </div>
  <a href="<?= url('/admin/crm/lista?unattended=1') ?>" class="btn btn-light btn-sm">Ver Leads Sem Atendimento</a>
</div>
<?php endif; ?>

<!-- Gráficos -->
<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="admin-card h-100">
      <h2 class="h6 text-warning text-uppercase mb-3">Funil Comercial por Etapa</h2>
      <canvas id="chartFunnel" height="120"></canvas>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="admin-card h-100">
      <h2 class="h6 text-warning text-uppercase mb-3">Origem dos Contatos</h2>
      <canvas id="chartSources" height="155"></canvas>
    </div>
  </div>
</div>

<!-- Desempenho por Corretor + Tarefas -->
<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="admin-card h-100">
      <h2 class="h6 text-warning text-uppercase mb-3">Desempenho por Corretor</h2>
      <div class="table-responsive">
        <table class="table table-sm admin-table align-middle mb-0">
          <thead>
            <tr>
              <th>Corretor</th>
              <th class="text-center">Leads</th>
              <th class="text-center">Visitas</th>
              <th class="text-center">Negociação</th>
              <th class="text-center">Convertidos</th>
              <th class="text-end">Taxa</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($leadMetrics['by_broker'] as $b): ?>
              <?php $rate = ((int) $b['total_leads'] > 0) ? round(((int) $b['converted'] / (int) $b['total_leads']) * 100, 1) : 0; ?>
              <tr>
                <td>
                  <strong><?= e($b['broker_name']) ?></strong>
                  <div class="small text-secondary"><?= e($b['creci']) ?></div>
                </td>
                <td class="text-center"><?= (int) $b['total_leads'] ?></td>
                <td class="text-center"><?= (int) $b['visits'] ?></td>
                <td class="text-center"><?= (int) $b['negotiating'] ?></td>
                <td class="text-center text-success fw-semibold"><?= (int) $b['converted'] ?></td>
                <td class="text-end"><?= number_format($rate, 1, ',', '.') ?>%</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="admin-card h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 text-warning text-uppercase mb-0">Próximas Tarefas de Retorno</h2>
        <a href="<?= url('/admin/crm') ?>" class="small text-warning">Abrir Kanban</a>
      </div>
      <?php if (empty($upcomingTasks)): ?>
        <p class="small text-secondary mb-0">Nenhuma tarefa pendente no momento.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-2">
          <?php foreach ($upcomingTasks as $t): ?>
            <div class="p-2 rounded border border-secondary border-opacity-25 d-flex justify-content-between align-items-center gap-2">
              <div>
                <a href="<?= url('/admin/crm/leads/' . $t['lead_id']) ?>" class="text-white fw-semibold text-decoration-none d-block"><?= e($t['title']) ?></a>
                <small class="text-secondary">
                  Lead: <?= e($t['lead_name']) ?> • Prazo: <?= e(format_date_br($t['due_at'], true)) ?>
                </small>
              </div>
              <form method="POST" action="<?= url('/admin/crm/tarefas/' . $t['id'] . '/toggle') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-success btn-sm" title="Marcar concluída">
                  <i class="bi bi-check-lg"></i>
                </button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Leads Recentes -->
<div class="admin-card">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h6 text-warning text-uppercase mb-0">Últimos Leads Recebidos</h2>
    <a href="<?= url('/admin/crm/lista') ?>" class="btn btn-outline-warning btn-sm">Ver Todos</a>
  </div>
  <div class="table-responsive">
    <table class="table table-sm admin-table align-middle mb-0">
      <thead>
        <tr>
          <th>Cliente</th>
          <th>Interesse / Origem</th>
          <th>Etapa</th>
          <th>Corretor</th>
          <th>Entrada</th>
          <th class="text-end">Ação</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentLeads as $l): ?>
          <tr>
            <td>
              <strong><?= e($l['name']) ?></strong>
              <?php if (!empty($l['is_demo'])): ?><span class="badge bg-purple ms-1" style="background:#7c3aed;">DEMO</span><?php endif; ?>
              <div class="small text-secondary"><?= e($l['phone'] ?: $l['email']) ?></div>
            </td>
            <td>
              <div><?= e(lead_interest_label((string) $l['interest_type'])) ?></div>
              <small class="text-secondary"><?= e(lead_source_label((string) $l['source'])) ?></small>
            </td>
            <td>
              <span class="badge" style="background:<?= e($l['status_color']) ?>;color:#0a0a0d;"><?= e($l['status_name']) ?></span>
            </td>
            <td class="small"><?= e($l['broker_name'] ?: 'Não atribuído') ?></td>
            <td class="small text-secondary"><?= e(format_date_br($l['created_at'], true)) ?></td>
            <td class="text-end">
              <a href="<?= url('/admin/crm/leads/' . $l['id']) ?>" class="btn btn-outline-light btn-sm">Atender</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (typeof Chart === 'undefined') return;

  const stages = <?= json_encode($leadMetrics['by_stage'], JSON_UNESCAPED_UNICODE) ?>;
  const sources = <?= json_encode(array_map(static fn($s) => ['label' => lead_source_label((string) $s['source']), 'total' => (int) $s['total']], $leadMetrics['by_source']), JSON_UNESCAPED_UNICODE) ?>;

  const funnelCtx = document.getElementById('chartFunnel');
  if (funnelCtx) {
    new Chart(funnelCtx, {
      type: 'bar',
      data: {
        labels: stages.map(s => s.name),
        datasets: [{
          label: 'Leads',
          data: stages.map(s => Number(s.total)),
          backgroundColor: stages.map(s => s.color || '#c8a45d'),
          borderRadius: 4
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { ticks: { color: '#cfcac0', font: { size: 11 } }, grid: { display: false } },
          y: { beginAtZero: true, ticks: { color: '#9b968e', stepSize: 1 }, grid: { color: 'rgba(255,255,255,0.06)' } }
        }
      }
    });
  }

  const srcCtx = document.getElementById('chartSources');
  if (srcCtx) {
    new Chart(srcCtx, {
      type: 'doughnut',
      data: {
        labels: sources.map(s => s.label),
        datasets: [{
          data: sources.map(s => s.total),
          backgroundColor: ['#c8a45d', '#60a5fa', '#22c55e', '#a78bfa', '#fb923c', '#f43f5e', '#38bdf8']
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom', labels: { color: '#cfcac0', font: { size: 11 } } }
        }
      }
    });
  }
});
</script>
