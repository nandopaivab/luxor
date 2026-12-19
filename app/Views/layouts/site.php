<?php
/** @var array $settings */
/** @var array $seo */
/** @var array $flashes */
/** @var string $content */
/** @var string $currentPath */

$seoTitle = $seo['title'] ?? ($settings['seo_site_title'] ?? 'LUXOR — Negócios Imobiliários');
$seoDesc = $seo['description'] ?? ($settings['seo_site_description'] ?? '');
$seoCanonical = $seo['canonical'] ?? base_url($currentPath);
$seoOgTitle = $seo['og_title'] ?? $seoTitle;
$seoOgDesc = $seo['og_description'] ?? $seoDesc;
$seoOgImage = $seo['og_image'] ?? base_url('/assets/img/hero-luxor.jpg');
$seoOgType = $seo['og_type'] ?? 'website';
$seoRobots = $seo['robots'] ?? 'index, follow';
$schemas = $seo['schemas'] ?? [];

$companyName = $settings['company_name'] ?? 'LUXOR — Negócios Imobiliários';
$companyCreci = $settings['company_creci'] ?? 'CRECI/ES 12.242-J';
$companyPhone = $settings['company_phone'] ?? '(27) 9.9696-8825';
$companyWhatsapp = $settings['company_whatsapp'] ?? '5527996968825';
$companyEmail = $settings['company_email'] ?? 'contato@imoveisluxor.com.br';
$companyTagline = $settings['company_tagline'] ?? 'Seu patrimônio merece uma representação à altura.';
$waDefaultMsg = $settings['whatsapp_default_message'] ?? 'Olá, encontrei a Luxor no site e gostaria de obter mais informações.';
$enableRentals = ($settings['enable_rentals'] ?? '1') === '1';

$gsc = trim((string) ($settings['google_search_console'] ?? ''));
$ga4 = trim((string) ($settings['google_analytics_id'] ?? ''));
$gtm = trim((string) ($settings['google_tag_manager_id'] ?? ''));
$metaPixel = trim((string) ($settings['meta_pixel_id'] ?? ''));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= e($seoTitle) ?></title>
  <meta name="description" content="<?= e($seoDesc) ?>">
  <meta name="robots" content="<?= e($seoRobots) ?>">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <meta name="theme-color" content="#070709">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="LUXOR">
  <link rel="manifest" href="<?= asset('/manifest.webmanifest') ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= asset('/assets/img/app-icon-180.png') ?>">
  <link rel="canonical" href="<?= e($seoCanonical) ?>">
  <link rel="icon" type="image/png" href="<?= asset('/assets/img/favicon.png') ?>">

  <meta property="og:locale" content="pt_BR">
  <meta property="og:type" content="<?= e($seoOgType) ?>">
  <meta property="og:site_name" content="<?= e($companyName) ?>">
  <meta property="og:title" content="<?= e($seoOgTitle) ?>">
  <meta property="og:description" content="<?= e($seoOgDesc) ?>">
  <meta property="og:url" content="<?= e($seoCanonical) ?>">
  <meta property="og:image" content="<?= e($seoOgImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($seoOgTitle) ?>">
  <meta name="twitter:description" content="<?= e($seoOgDesc) ?>">
  <meta name="twitter:image" content="<?= e($seoOgImage) ?>">

  <?php if ($gsc !== ''): ?>
  <meta name="google-site-verification" content="<?= e($gsc) ?>">
  <?php endif; ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= asset('/assets/css/luxor.css') ?>?v=202603" rel="stylesheet">

  <?php foreach ($schemas as $schema): ?>
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  <?php endforeach; ?>

  <?php if ($gtm !== ''): ?>
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= e($gtm) ?>');</script>
  <?php endif; ?>

  <?php if ($ga4 !== ''): ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga4) ?>"></script>
  <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($ga4) ?>');</script>
  <?php endif; ?>

  <?php if ($metaPixel !== ''): ?>
  <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?= e($metaPixel) ?>');fbq('track','PageView');</script>
  <?php endif; ?>
</head>
<body class="luxor-body">
  <?php if ($gtm !== ''): ?>
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= e($gtm) ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <?php endif; ?>

  <!-- Cabeçalho Editorial Minimalista -->
  <header class="lx-header">
    <div class="container lx-header-inner">
      <a class="lx-brand" href="<?= url('/') ?>" title="<?= e($companyName) ?>">
        <img src="<?= asset('/assets/img/logo-symbol.png') ?>" alt="<?= e($companyName) ?> — Emblema Oficial" class="lx-brand-mark" width="66" height="44">
        <span class="lx-brand-divider" aria-hidden="true"></span>
        <span class="lx-brand-text">
          <span class="lx-brand-title">LUXOR</span>
          <span class="lx-brand-sub">Negócios Imobiliários</span>
        </span>
      </a>

      <nav class="d-none d-xl-block" aria-label="Navegação principal">
        <ul class="lx-nav-links">
          <li><a class="<?= $currentPath === '/comprar' ? 'active' : '' ?>" href="<?= url('/comprar') ?>">Comprar</a></li>
          <?php if ($enableRentals): ?>
          <li><a class="<?= $currentPath === '/alugar' ? 'active' : '' ?>" href="<?= url('/alugar') ?>">Alugar</a></li>
          <?php endif; ?>
          <li><a class="<?= $currentPath === '/destaques' ? 'active' : '' ?>" href="<?= url('/destaques') ?>">Destaques</a></li>
          <li><a class="<?= $currentPath === '/avaliacao-de-imoveis' ? 'active' : '' ?>" href="<?= url('/avaliacao-de-imoveis') ?>">Avaliação</a></li>
          <li><a class="<?= $currentPath === '/sobre' ? 'active' : '' ?>" href="<?= url('/sobre') ?>">Sobre</a></li>
          <li><a class="<?= $currentPath === '/contato' ? 'active' : '' ?>" href="<?= url('/contato') ?>">Contato</a></li>
        </ul>
      </nav>

      <div class="d-flex align-items-center gap-2">
        <a href="<?= url('/vender-meu-imovel') ?>" class="btn btn-luxor-outline py-2 px-3 d-none d-md-inline-flex align-items-center">
          Vender Meu Imóvel
        </a>
        <button class="lx-menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#lxOffcanvasMenu" aria-controls="lxOffcanvasMenu" aria-label="Abrir menu completo">
          <i class="bi bi-list fs-5"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Menu Lateral Offcanvas -->
  <div class="offcanvas offcanvas-end lx-offcanvas" tabindex="-1" id="lxOffcanvasMenu" aria-labelledby="lxOffcanvasMenuLabel">
    <div class="offcanvas-header border-bottom border-gold py-4 px-4">
      <div>
        <div class="lx-brand-title" id="lxOffcanvasMenuLabel">LUXOR</div>
        <div class="lx-brand-sub"><?= e($companyCreci) ?></div>
      </div>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
    </div>
    <div class="offcanvas-body px-4 py-4 d-flex flex-column justify-content-between">
      <ul class="list-unstyled d-flex flex-column gap-3 mb-4">
        <li><a class="fs-5 font-serif text-white d-block" href="<?= url('/') ?>">Página Inicial</a></li>
        <li><a class="fs-5 font-serif text-white d-block" href="<?= url('/comprar') ?>">Comprar Imóveis</a></li>
        <?php if ($enableRentals): ?>
        <li><a class="fs-5 font-serif text-white d-block" href="<?= url('/alugar') ?>">Alugar Imóveis</a></li>
        <?php endif; ?>
        <li><a class="fs-5 font-serif text-white d-block" href="<?= url('/destaques') ?>">Imóveis em Destaque</a></li>
        <li><a class="fs-5 font-serif text-gold d-block" href="<?= url('/vender-meu-imovel') ?>">Vender Meu Imóvel</a></li>
        <li><a class="fs-5 font-serif text-white d-block" href="<?= url('/avaliacao-de-imoveis') ?>">Avaliação Patrimonial</a></li>
        <li><a class="fs-5 font-serif text-white d-block" href="<?= url('/sobre') ?>">Sobre a Luxor</a></li>
        <li><a class="fs-5 font-serif text-white d-block" href="<?= url('/contato') ?>">Contato</a></li>
      </ul>

      <div class="pt-4 border-top border-gold small text-sand">
        <div class="mb-2"><i class="bi bi-telephone text-gold me-2"></i><?= e($companyPhone) ?></div>
        <div class="mb-3"><i class="bi bi-envelope text-gold me-2"></i><?= e($companyEmail) ?></div>
        <button type="button" class="btn btn-luxor-whatsapp w-100 mb-3" data-bs-dismiss="offcanvas" onclick="toggleLuxorWhatsApp()">
          <i class="bi bi-whatsapp me-2"></i>Atendimento WhatsApp
        </button>
        <a href="<?= url('/admin/login') ?>" class="text-muted-luxor"><i class="bi bi-shield-lock me-1"></i>Acesso Administrativo</a>
      </div>
    </div>
  </div>

  <?php if (!empty($flashes)): ?>
  <div class="container mt-3">
    <?php foreach ($flashes as $type => $messages): ?>
      <?php $bsType = $type === 'error' ? 'danger' : $type; ?>
      <?php foreach ($messages as $msg): ?>
        <div class="alert alert-<?= e($bsType) ?> alert-dismissible fade show" role="alert">
          <?= e($msg) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <main id="main-content">
    <?= $content ?>
  </main>

  <!-- Rodapé Editorial Monumental -->
  <footer class="lx-footer">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?= asset('/assets/img/logo-symbol.png') ?>" alt="<?= e($companyName) ?>" class="lx-brand-mark" style="height:46px;" loading="lazy">
            <span class="lx-brand-divider" aria-hidden="true"></span>
            <div class="lx-brand-text">
              <span class="lx-brand-title">LUXOR</span>
              <span class="lx-brand-sub">Negócios Imobiliários</span>
            </div>
          </div>
          <p class="font-serif fs-4 text-gold mb-3" style="font-style:italic;">“<?= e($companyTagline) ?>”</p>
          <p class="small text-muted-luxor mb-1"><strong class="text-white"><?= e($companyCreci) ?></strong> • <?= e($settings['company_legal_name'] ?? 'Luxor Empreendimentos Imobiliários') ?></p>
          <p class="small text-muted-luxor mb-0"><?= e($settings['company_hours'] ?? '') ?></p>
        </div>

        <div class="col-6 col-lg-2">
          <h5>Portfólio</h5>
          <ul>
            <li><a href="<?= url('/comprar') ?>">Comprar Imóveis</a></li>
            <?php if ($enableRentals): ?>
            <li><a href="<?= url('/alugar') ?>">Alugar Imóveis</a></li>
            <?php endif; ?>
            <li><a href="<?= url('/destaques') ?>">Destaques</a></li>
            <li><a href="<?= url('/vender-meu-imovel') ?>">Vender Meu Imóvel</a></li>
            <li><a href="<?= url('/avaliacao-de-imoveis') ?>">Avaliação</a></li>
            <li><a href="<?= url('/sobre') ?>">Sobre a Luxor</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-3">
          <h5>Regiões no ES</h5>
          <ul>
            <li><a href="<?= url('/imoveis-de-luxo-em-vitoria-es') ?>">Imóveis de Luxo em Vitória ES</a></li>
            <li><a href="<?= url('/apartamentos-a-venda-na-praia-do-canto') ?>">Apartamentos na Praia do Canto</a></li>
            <li><a href="<?= url('/imoveis-em-jardim-camburi') ?>">Imóveis em Jardim Camburi</a></li>
            <li><a href="<?= url('/casas-a-venda-em-vila-velha') ?>">Casas e Imóveis em Vila Velha</a></li>
            <li><a href="<?= url('/imoveis-de-alto-padrao-em-guarapari') ?>">Alto Padrão em Guarapari</a></li>
            <li><a href="<?= url('/avaliacao-de-imoveis-em-vitoria') ?>">Avaliação em Vitória</a></li>
          </ul>
        </div>

        <div class="col-lg-3">
          <h5>Relacionamento</h5>
          <ul>
            <li><a href="javascript:void(0)" onclick="toggleLuxorWhatsApp()"><i class="bi bi-whatsapp text-gold me-2"></i><?= e($companyPhone) ?></a></li>
            <li><a href="mailto:<?= e($companyEmail) ?>"><i class="bi bi-envelope text-gold me-2"></i><?= e($companyEmail) ?></a></li>
            <li><i class="bi bi-geo-alt text-gold me-2"></i><?= e($settings['company_address'] ?? 'Vitória — ES') ?></li>
          </ul>
          <div class="d-flex gap-3 mt-3 fs-5">
            <?php if (!empty($settings['social_instagram'])): ?>
            <a href="<?= e($settings['social_instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <?php endif; ?>
            <?php if (!empty($settings['social_youtube'])): ?>
            <a href="<?= e($settings['social_youtube']) ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            <?php endif; ?>
            <?php if (!empty($settings['social_linkedin'])): ?>
            <a href="<?= e($settings['social_linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
            <?php endif; ?>
          </div>
          <div class="mt-4">
            <a href="<?= url('/admin/login') ?>" class="small text-muted-luxor"><i class="bi bi-shield-lock me-1"></i>Painel Administrativo</a>
          </div>
        </div>
      </div>

      <div class="lx-footer-watermark" aria-hidden="true">LUXOR</div>

      <div class="lx-footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div>&copy; <?= date('Y') ?> <strong><?= e($companyName) ?></strong> — <?= e($companyCreci) ?>. Todos os direitos reservados.</div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= url('/politica-de-privacidade') ?>" class="text-muted-luxor">Privacidade</a>
          <a href="<?= url('/politica-de-cookies') ?>" class="text-muted-luxor">Cookies</a>
          <a href="<?= url('/termos-de-uso') ?>" class="text-muted-luxor">Termos de Uso</a>
          <a href="javascript:void(0)" onclick="openCookiePreferences()" class="text-muted-luxor">Preferências</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Widget WhatsApp -->
  <div class="luxor-wa-widget">
    <div class="luxor-wa-popup" id="luxorWaPopup" role="dialog" aria-label="Atendimento via WhatsApp">
      <div class="luxor-wa-popup-header">
        <div>
          <strong class="text-white d-block"><i class="bi bi-whatsapp text-success me-2"></i>Concierge Luxor</strong>
          <small class="text-muted-luxor">Atendimento direto com um especialista</small>
        </div>
        <button type="button" class="btn-close btn-close-white btn-sm" id="luxorWaClose" aria-label="Fechar"></button>
      </div>
      <div class="p-3">
        <form id="luxorWaForm" data-whatsapp-number="<?= e($companyWhatsapp) ?>">
          <input type="hidden" id="wa_property_id" value="">
          <div class="mb-2">
            <label for="wa_name" class="form-label small text-sand mb-1">Seu nome *</label>
            <input type="text" id="wa_name" class="form-control form-control-sm luxor-form-control" required placeholder="Nome completo">
          </div>
          <div class="mb-2">
            <label for="wa_phone" class="form-label small text-sand mb-1">Seu WhatsApp *</label>
            <input type="tel" id="wa_phone" class="form-control form-control-sm luxor-form-control" required placeholder="(27) 99999-9999">
          </div>
          <div class="mb-3">
            <label for="wa_message" class="form-label small text-sand mb-1">Mensagem</label>
            <textarea id="wa_message" rows="2" class="form-control form-control-sm luxor-form-control" required><?= e($waDefaultMsg) ?></textarea>
          </div>
          <p class="text-muted-luxor mb-2" style="font-size:.7rem;">
            Ao continuar, você concorda com nossa <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a>.
          </p>
          <button type="submit" class="btn btn-luxor-whatsapp w-100 btn-sm">
            <i class="bi bi-whatsapp me-1"></i>Iniciar Conversa
          </button>
        </form>
      </div>
    </div>

    <button type="button" class="luxor-wa-fab" id="luxorWaToggle" title="Fale com a Luxor no WhatsApp" aria-label="Abrir atendimento WhatsApp">
      <i class="bi bi-whatsapp"></i>
    </button>
  </div>

  <!-- Banner LGPD -->
  <div class="luxor-cookie-banner" id="luxorCookieBanner" role="region" aria-label="Aviso de Cookies">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
      <div class="small text-sand">
        <strong class="text-white d-block mb-1"><i class="bi bi-shield-check text-gold me-1"></i>Privacidade e Cookies (LGPD)</strong>
        Utilizamos cookies essenciais e analíticos para aprimorar sua experiência. Consulte nossa
        <a href="<?= url('/politica-de-cookies') ?>">Política de Cookies</a> e <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a>.
      </div>
      <div class="d-flex flex-shrink-0 gap-2">
        <button type="button" class="btn btn-luxor-outline btn-sm py-2 px-3" onclick="setLuxorCookieConsent('essential')">Essenciais</button>
        <button type="button" class="btn btn-luxor-gold btn-sm py-2 px-3" onclick="setLuxorCookieConsent('all')">Aceitar</button>
      </div>
    </div>
  </div>

  <!-- Lightbox -->
  <div class="luxor-lightbox" id="luxorLightbox" role="dialog" aria-label="Imagem ampliada">
    <img id="luxorLightboxImg" src="" alt="Visualização ampliada">
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= asset('/assets/js/site.js') ?>"></script>
  <script>if ('serviceWorker' in navigator) { window.addEventListener('load', function () { navigator.serviceWorker.register('/sw.js').catch(function () {}); }); }</script>
</body>
</html>
