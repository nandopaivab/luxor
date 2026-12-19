<?php
use App\Core\Auth;

/** @var string $dateFrom */
/** @var string $dateTo */
/** @var array $leadMetrics */
/** @var array $propertyStats */

$kpi = $leadMetrics['kpi'];
?>

<div class="admin-card mb-4">
  <form method="GET" action="<?= url('/admin/relatorios') ?>" class="row g-2 align-items-end">
    <div class="col-md-3">
      <label class="form-label small text-secondary mb-1">Data inicial</label>
      <input type="date" name="de" value="<?= e($dateFrom) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-md-3">
      <label class="form-label small text-secondary mb-1">Data final</label>
      <input type="date" name="ate" value="<?= e($dateTo) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-gold btn-sm w-100">Filtrar Período</button>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end flex-wrap gap-2">
      <?php if (Auth::can('crm.export')): ?>
        <a href="<?= url('/admin/relatorios/exportar-leads') ?>?formato=csv&de=<?= e($dateFrom) ?>&ate=<?= e($dateTo) ?>" class="btn btn-outline-light btn-sm"><i class="bi bi-filetype-csv me-1"></i>Leads CSV</a>
        <a href="<?= url('/admin/relatorios/exportar-leads') ?>?formato=excel&de=<?= e($dateFrom) ?>&ate=<?= e($dateTo) ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Leads Excel</a>
      <?php endif; ?>
      <a href="<?= url('/admin/relatorios/exportar-imoveis') ?>?formato=excel" class="btn btn-outline-warning btn-sm"><i class="bi bi-buildings me-1"></i>Imóveis Excel</a>
    </div>
  </form>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="kpi-card"><div class="kpi-label">Leads no Período</div><div class="kpi-value mt-1"><?= (int) $kpi['total_leads'] ?></div></div></div>
  <div class="col-md-3"><div class="kpi-card"><div class="kpi-label">Convertidos</div><div class="kpi-value mt-1 text-success"><?= (int) $kpi['converted'] ?></div></div></div>
  <div class="col-md-3"><div class="kpi-card"><div class="kpi-label">Taxa de Conversão</div><div class="kpi-value mt-1 text-warning"><?= number_format((float) $kpi['conversion_rate'], 1, ',', '.') ?>%</div></div></div>
  <div class="col-md-3"><div class="kpi-card"><div class="kpi-label">Imóveis Publicados</div><div class="kpi-value mt-1"><?= (int) ($propertyStats['published'] ?? 0) ?> / <?= (int) ($propertyStats['total'] ?? 0) ?></div></div></div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="admin-card h-100">
      <h2 class="h6 text-warning text-uppercase mb-3">Leads por Origem</h2>
      <table class="table table-sm admin-table mb-0">
        <thead><tr><th>Origem</th><th class="text-end">Quantidade</th></tr></thead>
        <tbody>
          <?php foreach ($leadMetrics['by_source'] as $src): ?>
            <tr>
              <td><?= e(lead_source_label((string) $src['source'])) ?></td>
              <td class="text-end fw-semibold"><?= (int) $src['total'] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="admin-card h-100">
      <h2 class="h6 text-warning text-uppercase mb-3">Desempenho por Corretor</h2>
      <table class="table table-sm admin-table mb-0">
        <thead><tr><th>Corretor</th><th class="text-center">Leads</th><th class="text-center">Convertidos</th><th class="text-end">Conversão</th></tr></thead>
        <tbody>
          <?php foreach ($leadMetrics['by_broker'] as $b): ?>
            <?php $r = (int) $b['total_leads'] > 0 ? round(((int) $b['converted'] / (int) $b['total_leads']) * 100, 1) : 0; ?>
            <tr>
              <td><?= e($b['broker_name']) ?></td>
              <td class="text-center"><?= (int) $b['total_leads'] ?></td>
              <td class="text-center text-success fw-semibold"><?= (int) $b['converted'] ?></td>
              <td class="text-end"><?= number_format($r, 1, ',', '.') ?>%</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
