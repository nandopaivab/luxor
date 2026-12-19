<?php
/** @var array|null $page */
/** @var array $brokers */
/** @var array $breadcrumbs */
/** @var array $settings */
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
    <div class="luxor-kicker">Institucional • <?= e($settings['company_creci'] ?? 'CRECI/ES 12.242-J') ?></div>
    <h1 class="display-4 mb-2"><?= e($page['title'] ?? 'Sobre a Luxor Negócios Imobiliários') ?></h1>
    <p class="text-sand lead mb-0" style="max-width:720px;"><?= e($page['subtitle'] ?? ($settings['company_tagline'] ?? '')) ?></p>
  </div>
</section>

<section class="luxor-section">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-7 luxor-prose">
        <?= $page['content_html'] ?? '' ?>

        <div class="row g-3 mt-4">
          <div class="col-sm-6">
            <div class="luxor-panel py-3">
              <div class="text-gold small text-uppercase mb-1" style="letter-spacing:.14em;">Assinatura</div>
              <strong class="text-white">LUXOR — NEGÓCIOS IMOBILIÁRIOS</strong>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="luxor-panel py-3">
              <div class="text-gold small text-uppercase mb-1" style="letter-spacing:.14em;">Registro Profissional</div>
              <strong class="text-white"><?= e($settings['company_creci'] ?? 'CRECI/ES 12.242-J') ?></strong>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="luxor-panel">
          <img src="<?= asset('/assets/img/owner-capture.jpg') ?>" alt="Luxor Negócios Imobiliários — Representação Patrimonial" class="img-fluid rounded mb-4" loading="lazy">
          <h3 class="h4 text-gold mb-2">“<?= e($settings['company_tagline'] ?? 'Seu patrimônio merece uma representação à altura.') ?>”</h3>
          <p class="small text-sand mb-4">
            Atuamos na captação exclusiva, avaliação mercadológica e comercialização de apartamentos, casas em condomínio, coberturas e terrenos estratégicos no Espírito Santo.
          </p>
          <div class="d-grid gap-2">
            <a href="<?= url('/vender-meu-imovel') ?>" class="btn btn-luxor-gold">Quero Vender Meu Imóvel</a>
            <a href="<?= url('/contato') ?>" class="btn btn-luxor-outline">Falar com a Diretoria</a>
          </div>
        </div>
      </div>
    </div>

    <?php if (!empty($brokers)): ?>
    <div class="mt-5 pt-5 border-top border-gold">
      <div class="luxor-kicker">Equipe Especializada</div>
      <h2 class="h2 mb-4">Corretores e Consultores</h2>
      <div class="row g-4">
        <?php foreach ($brokers as $broker): ?>
          <?php $brokerPhoto = $broker['photo'] ?: ($broker['avatar'] ?: ''); ?>
          <div class="col-md-6">
            <div class="luxor-panel d-flex flex-column flex-sm-row gap-4 align-items-center align-items-sm-start h-100">
              <?php if ($brokerPhoto !== ''): ?>
                <img src="<?= asset($brokerPhoto) ?>" alt="<?= e($broker['name']) ?>" class="border border-gold flex-shrink-0" style="width:124px;height:144px;object-fit:cover;object-position:top center;" loading="lazy">
              <?php else: ?>
                <div class="border border-gold flex-shrink-0 d-flex align-items-center justify-content-center" style="width:124px;height:144px;background:var(--lx-graphite-soft);">
                  <img src="<?= asset('/assets/img/logo-symbol.png') ?>" alt="<?= e($broker['name']) ?>" style="height:42px;opacity:.8;" loading="lazy">
                </div>
              <?php endif; ?>
              <div>
                <h3 class="h4 mb-1"><?= e($broker['name']) ?></h3>
                <div class="small text-gold fw-semibold mb-2"><?= e($broker['creci']) ?></div>
                <?php if (!empty($broker['specialty'])): ?>
                  <div class="small text-white mb-2"><?= e($broker['specialty']) ?></div>
                <?php endif; ?>
                <?php if (!empty($broker['bio'])): ?>
                  <p class="small text-muted-luxor mb-3"><?= e($broker['bio']) ?></p>
                <?php endif; ?>
                <?php if (!empty($broker['whatsapp'])): ?>
                  <a href="<?= e(whatsapp_url($broker['whatsapp'], 'Olá ' . $broker['name'] . ', encontrei seu contato no site da Luxor Negócios Imobiliários.')) ?>" target="_blank" rel="noopener" class="btn btn-luxor-whatsapp btn-sm">
                    <i class="bi bi-whatsapp me-1"></i>Falar via WhatsApp
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
