<?php
/** @var string $heading */
/** @var string $subheading */
/** @var string $forcedPurpose */
/** @var array $filters */
/** @var array $result */
/** @var array $cities */
/** @var array $neighborhoods */
/** @var array $propertyTypes */
/** @var array $features */
/** @var array $breadcrumbs */
/** @var string $canonicalPath */
/** @var array $settings */

$enableRentals = ($settings['enable_rentals'] ?? '1') === '1';
$selectedFeatures = array_map('intval', (array) ($filters['features'] ?? []));
?>

<section class="luxor-page-header">
  <div class="container">
    <nav class="luxor-breadcrumb" aria-label="Breadcrumb">
      <?php foreach ($breadcrumbs as $idx => $b): ?>
        <?php if ($idx > 0): ?><span class="sep">/</span><?php endif; ?>
        <?php if ($idx < count($breadcrumbs) - 1): ?>
          <a href="<?= url($b['url']) ?>"><?= e($b['label']) ?></a>
        <?php else: ?>
          <span><?= e($b['label']) ?></span>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <div class="luxor-kicker">Portfólio Luxor</div>
    <h1 class="display-4 mb-2"><?= e($heading) ?></h1>
    <p class="text-sand mb-0"><?= e($subheading) ?></p>
  </div>
</section>

<section class="luxor-section-sm">
  <div class="container">
    <!-- Filtros Avançados -->
    <div class="luxor-panel mb-5">
      <form action="<?= url($canonicalPath) ?>" method="GET">
        <div class="row g-3">
          <div class="col-md-4 col-lg-3">
            <label for="f_q" class="form-label small text-gold">Busca por palavra-chave ou código</label>
            <input type="search" id="f_q" name="q" value="<?= e($filters['q']) ?>" class="form-control luxor-form-control" placeholder="Ex.: Praia do Canto, LUX-008">
          </div>

          <?php if ($forcedPurpose === ''): ?>
          <div class="col-md-4 col-lg-2">
            <label for="f_finalidade" class="form-label small text-gold">Finalidade</label>
            <select id="f_finalidade" name="finalidade" class="form-select luxor-form-select">
              <option value="">Todas</option>
              <option value="venda" <?= $filters['purpose'] === 'venda' ? 'selected' : '' ?>>Venda</option>
              <?php if ($enableRentals): ?>
              <option value="locacao" <?= $filters['purpose'] === 'locacao' ? 'selected' : '' ?>>Locação</option>
              <?php endif; ?>
            </select>
          </div>
          <?php endif; ?>

          <div class="col-md-4 col-lg-2">
            <label for="f_cidade" class="form-label small text-gold">Cidade</label>
            <select id="f_cidade" name="cidade" class="form-select luxor-form-select" data-neighborhood-target="f_bairro">
              <option value="">Todas</option>
              <?php foreach ($cities as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (int) $filters['city_id'] === (int) $c['id'] ? 'selected' : '' ?>>
                  <?= e($c['name']) ?>/<?= e($c['uf']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4 col-lg-2">
            <label for="f_bairro" class="form-label small text-gold">Bairro</label>
            <select id="f_bairro" name="bairro" class="form-select luxor-form-select">
              <option value="">Todos</option>
              <?php foreach ($neighborhoods as $n): ?>
                <option value="<?= (int) $n['id'] ?>" <?= (int) $filters['neighborhood_id'] === (int) $n['id'] ? 'selected' : '' ?>>
                  <?= e($n['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4 col-lg-3">
            <label for="f_tipo" class="form-label small text-gold">Tipo de Imóvel</label>
            <select id="f_tipo" name="tipo" class="form-select luxor-form-select">
              <option value="">Todos os tipos</option>
              <?php foreach ($propertyTypes as $t): ?>
                <option value="<?= (int) $t['id'] ?>" <?= (int) $filters['property_type_id'] === (int) $t['id'] ? 'selected' : '' ?>>
                  <?= e($t['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-6 col-md-3 col-lg-2">
            <label for="f_min" class="form-label small text-gold">Valor Mínimo</label>
            <input type="text" id="f_min" name="valor_min" value="<?= e($filters['min_price']) ?>" class="form-control luxor-form-control" placeholder="R$ 500.000">
          </div>

          <div class="col-6 col-md-3 col-lg-2">
            <label for="f_max" class="form-label small text-gold">Valor Máximo</label>
            <input type="text" id="f_max" name="valor_max" value="<?= e($filters['max_price']) ?>" class="form-control luxor-form-control" placeholder="R$ 5.000.000">
          </div>

          <div class="col-6 col-md-3 col-lg-2">
            <label for="f_quartos" class="form-label small text-gold">Quartos (mín.)</label>
            <select id="f_quartos" name="quartos" class="form-select luxor-form-select">
              <option value="">Qualquer</option>
              <?php foreach ([1, 2, 3, 4, 5] as $q): ?>
                <option value="<?= $q ?>" <?= (int) $filters['bedrooms'] === $q ? 'selected' : '' ?>><?= $q ?>+ quartos</option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-6 col-md-3 col-lg-3">
            <label for="f_ordenar" class="form-label small text-gold">Ordenar por</label>
            <select id="f_ordenar" name="ordenar" class="form-select luxor-form-select">
              <option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : '' ?>>Destaques primeiro</option>
              <option value="recent" <?= $filters['sort'] === 'recent' ? 'selected' : '' ?>>Mais recentes</option>
              <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Menor valor</option>
              <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Maior valor</option>
              <option value="area_desc" <?= $filters['sort'] === 'area_desc' ? 'selected' : '' ?>>Maior área</option>
            </select>
          </div>

          <div class="col-lg-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-luxor-gold flex-grow-1">Filtrar Imóveis</button>
            <a href="<?= url($canonicalPath) ?>" class="btn btn-luxor-outline" title="Limpar filtros"><i class="bi bi-x-lg"></i></a>
          </div>
        </div>

        <?php if (!empty($features)): ?>
        <div class="mt-3 pt-3 border-top border-gold">
          <a class="small text-gold" data-bs-toggle="collapse" href="#collapseFeatures" role="button" aria-expanded="<?= !empty($selectedFeatures) ? 'true' : 'false' ?>">
            <i class="bi bi-sliders me-1"></i>Filtrar por características e diferenciais
          </a>
          <div class="collapse <?= !empty($selectedFeatures) ? 'show' : '' ?> mt-2" id="collapseFeatures">
            <div class="d-flex flex-wrap gap-3">
              <?php foreach ($features as $feat): ?>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="caracteristicas[]" value="<?= (int) $feat['id'] ?>" id="feat_<?= (int) $feat['id'] ?>" <?= in_array((int) $feat['id'], $selectedFeatures, true) ? 'checked' : '' ?>>
                  <label class="form-check-label small text-sand" for="feat_<?= (int) $feat['id'] ?>"><?= e($feat['name']) ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </form>
    </div>

    <!-- Resultado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <p class="small text-muted-luxor mb-0">
        Exibindo <strong class="text-white"><?= count($result['items']) ?></strong> de <strong class="text-white"><?= (int) $result['total'] ?></strong> imóvel(is) encontrado(s).
      </p>
    </div>

    <?php if (empty($result['items'])): ?>
      <div class="luxor-panel text-center py-5">
        <i class="bi bi-building-exclamation fs-1 text-gold d-block mb-3"></i>
        <h2 class="h3 mb-2">Nenhum imóvel encontrado com estes filtros</h2>
        <p class="text-sand mb-4">Nossa equipe possui imóveis em carteira reservada (off-market). Conte-nos o perfil que procura.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
          <a href="<?= url($canonicalPath) ?>" class="btn btn-luxor-outline">Limpar Filtros</a>
          <a href="<?= url('/contato') ?>" class="btn btn-luxor-gold">Solicitar Curadoria Privativa</a>
        </div>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($result['items'] as $property): ?>
          <div class="col-md-6 col-lg-4">
            <?php require LUXOR_ROOT . '/app/Views/site/_property_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Paginação -->
      <?php if ((int) $result['total_pages'] > 1): ?>
      <nav aria-label="Paginação" class="mt-5">
        <ul class="pagination justify-content-center luxor-pagination">
          <?php for ($p = 1; $p <= (int) $result['total_pages']; $p++): ?>
            <?php $qs = array_merge($_GET, ['pagina' => $p]); ?>
            <li class="page-item <?= $p === (int) $result['page'] ? 'active' : '' ?>">
              <a class="page-link" href="<?= url($canonicalPath) ?>?<?= e(http_build_query($qs)) ?>"><?= $p ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
