<?php
/** @var array $page */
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
    <div class="luxor-kicker">Documentação Legal & LGPD</div>
    <h1 class="display-5 mb-2"><?= e($page['title']) ?></h1>
    <?php if (!empty($page['subtitle'])): ?>
      <p class="text-sand mb-0"><?= e($page['subtitle']) ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="luxor-section-sm">
  <div class="container">
    <div class="luxor-panel p-4 p-lg-5 luxor-prose">
      <?= $page['content_html'] ?>
      <div class="mt-4 pt-3 border-top border-gold small text-muted-luxor">
        Última atualização: <?= e(format_date_br($page['updated_at'] ?? null)) ?>.
        <?php if ($page['slug'] === 'politica-de-cookies'): ?>
          <button type="button" class="btn btn-luxor-outline btn-sm ms-3" onclick="openCookiePreferences()">Revisar Preferências de Cookies</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
