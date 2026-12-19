<?php
/** @var array $property */
$img = $property['primary_image'] ?: '/assets/img/hero-luxor.jpg';
$area = !empty($property['built_area']) ? $property['built_area'] : ($property['land_area'] ?? null);
$displayPrice = !empty($property['price_on_request'])
    ? 'Sob consulta'
    : (!empty($property['price'])
        ? format_money($property['price'])
        : (!empty($property['rent_price']) ? format_money($property['rent_price']) . '/mês' : 'Sob consulta'));
?>
<article class="property-card">
  <a href="<?= url('/imoveis/' . $property['slug']) ?>" class="property-card-media d-block">
    <img src="<?= asset($img) ?>" alt="<?= e($property['title']) ?> — <?= e($property['city_name'] ?? '') ?>" loading="lazy">
    <div class="property-badges">
      <div class="d-flex flex-wrap gap-1">
        <?php if (!empty($property['is_demo'])): ?>
          <span class="luxor-badge luxor-badge-demo">Demonstração</span>
        <?php elseif (!empty($property['badge_label'])): ?>
          <span class="luxor-badge luxor-badge-gold"><?= e($property['badge_label']) ?></span>
        <?php endif; ?>
        <span class="luxor-badge luxor-badge-dark"><?= e(purpose_label((string) $property['purpose'])) ?></span>
      </div>
      <span class="luxor-badge luxor-badge-dark"><?= e($property['internal_code']) ?></span>
    </div>
  </a>

  <div class="property-card-body">
    <div class="property-card-location">
      <i class="bi bi-geo-alt me-1"></i>
      <?= e(($property['neighborhood_name'] ? $property['neighborhood_name'] . ' • ' : '') . ($property['city_name'] ?? '') . '/' . ($property['city_uf'] ?? $property['uf'] ?? 'ES')) ?>
    </div>

    <h3 class="property-card-title">
      <a href="<?= url('/imoveis/' . $property['slug']) ?>"><?= e($property['title']) ?></a>
    </h3>

    <div class="d-flex align-items-baseline justify-content-between gap-2 mb-2">
      <div class="property-card-price mb-0"><?= e($displayPrice) ?></div>
      <?php if (!empty($property['previous_price']) && (float) $property['previous_price'] > (float) ($property['price'] ?? 0)): ?>
        <small class="text-muted-luxor text-decoration-line-through"><?= e(format_money($property['previous_price'])) ?></small>
      <?php endif; ?>
    </div>

    <div class="property-card-specs">
      <?php if ($area): ?>
        <span title="Área"><i class="bi bi-aspect-ratio"></i> <?= e(format_area($area)) ?></span>
      <?php endif; ?>
      <?php if ((int) ($property['bedrooms'] ?? 0) > 0): ?>
        <span title="Quartos"><i class="bi bi-door-open"></i> <?= (int) $property['bedrooms'] ?> qto(s)</span>
      <?php endif; ?>
      <?php if ((int) ($property['suites'] ?? 0) > 0): ?>
        <span title="Suítes"><i class="bi bi-gem"></i> <?= (int) $property['suites'] ?> suíte(s)</span>
      <?php endif; ?>
      <?php if ((int) ($property['parking_spaces'] ?? 0) > 0): ?>
        <span title="Vagas"><i class="bi bi-car-front"></i> <?= (int) $property['parking_spaces'] ?> vaga(s)</span>
      <?php endif; ?>
      <span class="ms-auto text-gold small fw-medium"><?= e($property['type_name'] ?? '') ?></span>
    </div>
  </div>
</article>
