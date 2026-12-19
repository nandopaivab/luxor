<?php
/** @var array $page */
/** @var array $properties */
/** @var bool $fallbackShown */
/** @var array $otherLocalPages */
/** @var array $breadcrumbs */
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
    <div class="luxor-kicker">Guia Regional Luxor</div>
    <h1 class="display-4 mb-2"><?= e($page['title']) ?></h1>
    <?php if (!empty($page['subtitle'])): ?>
      <p class="text-sand lead mb-0" style="max-width:760px;"><?= e($page['subtitle']) ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="luxor-section-sm">
  <div class="container">
    <div class="row g-5 mb-5">
      <div class="col-lg-8 luxor-prose">
        <?= $page['content_html'] ?>
      </div>
      <div class="col-lg-4">
        <div class="luxor-panel">
          <h3 class="h5 text-gold mb-2">Assessoria Personalizada</h3>
          <p class="small text-sand mb-3">
            Busca um imóvel com características específicas nesta região ou deseja vender seu patrimônio com discrição?
          </p>
          <div class="d-grid gap-2">
            <a href="<?= url('/vender-meu-imovel') ?>" class="btn btn-luxor-gold btn-sm">Vender Meu Imóvel</a>
            <a href="<?= url('/avaliacao-de-imoveis') ?>" class="btn btn-luxor-outline btn-sm">Avaliação Patrimonial</a>
            <button type="button" class="btn btn-luxor-whatsapp btn-sm" onclick="toggleLuxorWhatsApp(<?= e(json_encode('Olá, vi a página ' . $page['title'] . ' no site da Luxor e gostaria de atendimento.', JSON_UNESCAPED_UNICODE)) ?>)">
              <i class="bi bi-whatsapp me-1"></i>Conversar no WhatsApp
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Imóveis relacionados à região -->
    <div class="mb-5">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
          <div class="luxor-kicker">Seleção Disponível</div>
          <h2 class="h2 mb-0"><?= $fallbackShown ? 'Oportunidades Selecionadas pela Luxor' : 'Imóveis Disponíveis nesta Região' ?></h2>
        </div>
        <a href="<?= url('/comprar') ?>" class="btn btn-luxor-outline btn-sm">Ver catálogo completo</a>
      </div>

      <div class="row g-4">
        <?php foreach ($properties as $property): ?>
          <div class="col-md-6 col-lg-4">
            <?php require LUXOR_ROOT . '/app/Views/site/_property_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Links internos para outros guias regionais -->
    <?php if (!empty($otherLocalPages)): ?>
    <div class="pt-4 border-top border-gold">
      <h3 class="h5 text-gold mb-3">Outras Regiões e Especialidades Luxor</h3>
      <div class="d-flex flex-wrap gap-2">
        <?php foreach ($otherLocalPages as $op): ?>
          <?php if ($op['slug'] === $page['slug']) continue; ?>
          <a href="<?= url('/' . $op['slug']) ?>" class="btn btn-luxor-outline btn-sm"><?= e($op['title']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
