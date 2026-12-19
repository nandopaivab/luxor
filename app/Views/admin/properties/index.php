<?php
use App\Core\Auth;

/** @var array $filters */
/** @var array $result */
/** @var array $cities */
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <p class="small text-secondary mb-0">Total encontrado: <strong class="text-white"><?= (int) $result['total'] ?></strong> imóvel(is).</p>
  </div>
  <?php if (Auth::can('properties.create')): ?>
  <a href="<?= url('/admin/imoveis/novo') ?>" class="btn btn-gold btn-sm">
    <i class="bi bi-plus-lg me-1"></i>Cadastrar Novo Imóvel
  </a>
  <?php endif; ?>
</div>

<!-- Filtros -->
<div class="admin-card mb-4">
  <form method="GET" action="<?= url('/admin/imoveis') ?>" class="row g-2 align-items-end">
    <div class="col-md-3">
      <label class="form-label small text-secondary mb-1">Buscar</label>
      <input type="search" name="q" value="<?= e($filters['q']) ?>" class="form-control form-control-sm" placeholder="Código, título, bairro...">
    </div>
    <div class="col-md-2">
      <label class="form-label small text-secondary mb-1">Finalidade</label>
      <select name="purpose" class="form-select form-select-sm">
        <option value="">Todas</option>
        <option value="venda" <?= $filters['purpose'] === 'venda' ? 'selected' : '' ?>>Venda</option>
        <option value="locacao" <?= $filters['purpose'] === 'locacao' ? 'selected' : '' ?>>Locação</option>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label small text-secondary mb-1">Status</label>
      <select name="status" class="form-select form-select-sm">
        <option value="">Todos</option>
        <option value="disponivel" <?= $filters['status'] === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
        <option value="reservado" <?= $filters['status'] === 'reservado' ? 'selected' : '' ?>>Reservado</option>
        <option value="vendido" <?= $filters['status'] === 'vendido' ? 'selected' : '' ?>>Vendido</option>
        <option value="alugado" <?= $filters['status'] === 'alugado' ? 'selected' : '' ?>>Alugado</option>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label small text-secondary mb-1">Cidade</label>
      <select name="city_id" class="form-select form-select-sm">
        <option value="">Todas</option>
        <?php foreach ($cities as $c): ?>
          <option value="<?= (int) $c['id'] ?>" <?= (int) $filters['city_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-gold btn-sm flex-grow-1">Filtrar</button>
      <a href="<?= url('/admin/imoveis') ?>" class="btn btn-outline-secondary btn-sm">Limpar</a>
    </div>
  </form>
</div>

<!-- Tabela -->
<div class="admin-card">
  <div class="table-responsive">
    <table class="table admin-table align-middle mb-0">
      <thead>
        <tr>
          <th>Imóvel</th>
          <th>Localização</th>
          <th>Valor</th>
          <th>Status</th>
          <th>Site</th>
          <th class="text-end">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($result['items'] as $p): ?>
          <?php $thumb = $p['primary_image'] ?: '/assets/img/hero-luxor.jpg'; ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <img src="<?= asset($thumb) ?>" alt="" class="rounded" style="width:68px;height:48px;object-fit:cover;">
                <div>
                  <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-dark border border-warning text-warning"><?= e($p['internal_code']) ?></span>
                    <?php if (!empty($p['is_featured'])): ?><span class="badge bg-warning text-dark">Destaque</span><?php endif; ?>
                    <?php if (!empty($p['is_demo'])): ?><span class="badge" style="background:#7c3aed;">DEMO</span><?php endif; ?>
                  </div>
                  <strong class="text-white d-block mt-1"><?= e($p['title']) ?></strong>
                  <small class="text-secondary"><?= e($p['type_name']) ?> • <?= e(purpose_label((string) $p['purpose'])) ?></small>
                </div>
              </div>
            </td>
            <td class="small">
              <?= e($p['neighborhood_name'] ?: '—') ?><br>
              <span class="text-secondary"><?= e($p['city_name']) ?>/<?= e($p['uf']) ?></span>
            </td>
            <td class="fw-semibold text-warning">
              <?= !empty($p['price_on_request']) ? 'Sob consulta' : format_money($p['price'] ?? $p['rent_price'], true) ?>
            </td>
            <td>
              <span class="badge bg-secondary"><?= e(property_status_label((string) $p['status'])) ?></span>
            </td>
            <td>
              <?php if (!empty($p['is_published'])): ?>
                <span class="badge bg-success">Publicado</span>
              <?php else: ?>
                <span class="badge bg-dark border border-secondary text-secondary">Rascunho</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <?php if (!empty($p['is_published'])): ?>
                <a href="<?= url('/imoveis/' . $p['slug']) ?>" target="_blank" class="btn btn-outline-light btn-sm" title="Ver no site">
                  <i class="bi bi-eye"></i>
                </a>
                <?php endif; ?>
                <?php if (Auth::can('properties.publish')): ?>
                <form method="POST" action="<?= url('/admin/imoveis/' . $p['id'] . '/publicar') ?>" class="d-inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline-warning btn-sm" title="<?= !empty($p['is_published']) ? 'Despublicar' : 'Publicar' ?>">
                    <i class="bi <?= !empty($p['is_published']) ? 'bi-toggle-on' : 'bi-toggle-off' ?>"></i>
                  </button>
                </form>
                <?php endif; ?>
                <?php if (Auth::can('properties.edit')): ?>
                <a href="<?= url('/admin/imoveis/' . $p['id'] . '/editar') ?>" class="btn btn-outline-info btn-sm" title="Editar">
                  <i class="bi bi-pencil"></i>
                </a>
                <?php endif; ?>
                <?php if (Auth::can('properties.delete')): ?>
                <form method="POST" action="<?= url('/admin/imoveis/' . $p['id'] . '/excluir') ?>" class="d-inline" onsubmit="return confirm('Confirma excluir este imóvel do catálogo?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
