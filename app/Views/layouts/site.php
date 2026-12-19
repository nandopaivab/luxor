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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($seoTitle) ?></title>
  <meta name="description" content="<?= e($seoDesc) ?>">
  <meta name="robots" content="<?= e($seoRobots) ?>">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <link rel="canonical" href="<?= e($seoCanonical) ?>">
  <link rel="icon" type="image/png" href="<?= asset('/assets/img/favicon.png') ?>">

  <!-- Open Graph & Social -->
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

  <!-- Google Fonts: Cormorant Garamond + Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= asset('/assets/css/luxor.css') ?>" rel="stylesheet">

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

  <!-- Barra Institucional Superior -->
  <div class="luxor-topbar d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-4">
        <span><strong class="text-gold"><?= e($companyCreci) ?></strong> — <?= e($settings['company_address'] ?? 'Vitória / ES') ?></span>
        <a href="tel:<?= e(clean_phone($companyPhone)) ?>"><i class="bi bi-telephone me-1 text-gold"></i><?= e($companyPhone) ?></a>
        <a href="mailto:<?= e($companyEmail) ?>"><i class="bi bi-envelope me-1 text-gold"></i><?= e($companyEmail) ?></a>
      </div>
      <div class="d-flex align-items-center gap-3">
        <a href="javascript:void(0)" onclick="toggleLuxorWhatsApp()"><i class="bi bi-whatsapp text-success me-1"></i>Atendimento WhatsApp</a>
        <?php if (!empty($settings['social_instagram'])): ?>
        <a href="<?= e($settings['social_instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram Luxor"><i class="bi bi-instagram"></i></a>
        <?php endif; ?>
        <?php if (!empty($settings['social_youtube'])): ?>
        <a href="<?= e($settings['social_youtube']) ?>" target="_blank" rel="noopener" aria-label="YouTube Luxor"><i class="bi bi-youtube"></i></a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Navegação Principal -->
  <header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark luxor-navbar">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-3" href="<?= url('/') ?>" title="<?= e($companyName) ?>">
          <img src="<?= asset('/assets/img/logo4.png') ?>" alt="<?= e($companyName) ?> — Logomarca Oficial" width="62" height="62">
          <span class="d-none d-sm-flex flex-column lh-1">
            <span class="font-serif fs-4 text-white fw-semibold" style="letter-spacing:.12em;">LUXOR</span>
            <small class="text-gold" style="font-size:.62rem;letter-spacing:.22em;">NEGÓCIOS IMOBILIÁRIOS</small>
          </span>
        </a>

        <button class="navbar-toggler border-gold" type="button" data-bs-toggle="collapse" data-bs-target="#luxorMainNav" aria-controls="luxorMainNav" aria-expanded="false" aria-label="Abrir menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="luxorMainNav">
          <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
            <li class="nav-item">
              <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>" href="<?= url('/') ?>">Início</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPath === '/sobre' ? 'active' : '' ?>" href="<?= url('/sobre') ?>">Sobre</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPath === '/comprar' ? 'active' : '' ?>" href="<?= url('/comprar') ?>">Comprar</a>
            </li>
            <?php if ($enableRentals): ?>
            <li class="nav-item">
              <a class="nav-link <?= $currentPath === '/alugar' ? 'active' : '' ?>" href="<?= url('/alugar') ?>">Alugar</a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
              <a class="nav-link <?= $currentPath === '/destaques' ? 'active' : '' ?>" href="<?= url('/destaques') ?>">Destaques</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPath === '/avaliacao-de-imoveis' ? 'active' : '' ?>" href="<?= url('/avaliacao-de-imoveis') ?>">Avaliação</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPath === '/contato' ? 'active' : '' ?>" href="<?= url('/contato') ?>">Contato</a>
            </li>
            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
              <a class="btn btn-luxor-gold btn-sm px-3 py-2" href="<?= url('/vender-meu-imovel') ?>">
                Vender Meu Imóvel
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Mensagens de retorno -->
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

  <!-- Rodapé Institucional -->
  <footer class="luxor-footer">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?= asset('/assets/img/logo4.png') ?>" alt="<?= e($companyName) ?>" height="64" loading="lazy">
            <div>
              <div class="font-serif fs-4 text-white fw-semibold" style="letter-spacing:.12em;">LUXOR</div>
              <div class="text-gold" style="font-size:.68rem;letter-spacing:.2em;">NEGÓCIOS IMOBILIÁRIOS</div>
            </div>
          </div>
          <p class="text-sand small mb-3"><?= e($companyTagline) ?></p>
          <p class="text-muted-luxor small mb-1"><strong class="text-white"><?= e($companyCreci) ?></strong> — <?= e($settings['company_legal_name'] ?? 'Luxor Empreendimentos Imobiliários') ?></p>
          <p class="text-muted-luxor small mb-0"><?= e($settings['company_hours'] ?? '') ?></p>
        </div>

        <div class="col-6 col-lg-2">
          <h5>Navegação</h5>
          <ul>
            <li><a href="<?= url('/') ?>">Página Inicial</a></li>
            <li><a href="<?= url('/sobre') ?>">Sobre a Luxor</a></li>
            <li><a href="<?= url('/comprar') ?>">Comprar Imóveis</a></li>
            <?php if ($enableRentals): ?>
            <li><a href="<?= url('/alugar') ?>">Alugar Imóveis</a></li>
            <?php endif; ?>
            <li><a href="<?= url('/destaques') ?>">Imóveis em Destaque</a></li>
            <li><a href="<?= url('/vender-meu-imovel') ?>">Vender Meu Imóvel</a></li>
            <li><a href="<?= url('/avaliacao-de-imoveis') ?>">Avaliação de Imóveis</a></li>
            <li><a href="<?= url('/contato') ?>">Contato</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-3">
          <h5>Regiões Atendidas</h5>
          <ul>
            <li><a href="<?= url('/imoveis-de-luxo-em-vitoria-es') ?>">Imóveis de Luxo em Vitória ES</a></li>
            <li><a href="<?= url('/apartamentos-a-venda-na-praia-do-canto') ?>">Apartamentos na Praia do Canto</a></li>
            <li><a href="<?= url('/imoveis-em-jardim-camburi') ?>">Imóveis em Jardim Camburi</a></li>
            <li><a href="<?= url('/casas-a-venda-em-vila-velha') ?>">Casas e Imóveis em Vila Velha</a></li>
            <li><a href="<?= url('/imoveis-de-alto-padrao-em-guarapari') ?>">Alto Padrão em Guarapari</a></li>
            <li><a href="<?= url('/avaliacao-de-imoveis-em-vitoria') ?>">Avaliação de Imóveis em Vitória</a></li>
          </ul>
        </div>

        <div class="col-lg-3">
          <h5>Atendimento</h5>
          <ul>
            <li><i class="bi bi-whatsapp text-gold me-2"></i><a href="javascript:void(0)" onclick="toggleLuxorWhatsApp()"><?= e($companyPhone) ?></a></li>
            <li><i class="bi bi-envelope text-gold me-2"></i><a href="mailto:<?= e($companyEmail) ?>"><?= e($companyEmail) ?></a></li>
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
            <a href="<?= url('/admin/login') ?>" class="small text-muted-luxor"><i class="bi bi-shield-lock me-1"></i>Área Administrativa</a>
          </div>
        </div>
      </div>

      <div class="luxor-footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div>
          &copy; <?= date('Y') ?> <strong><?= e($companyName) ?></strong> — <?= e($companyCreci) ?>. Todos os direitos reservados.
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= url('/politica-de-privacidade') ?>" class="text-muted-luxor">Política de Privacidade</a>
          <a href="<?= url('/politica-de-cookies') ?>" class="text-muted-luxor">Política de Cookies</a>
          <a href="<?= url('/termos-de-uso') ?>" class="text-muted-luxor">Termos de Uso</a>
          <a href="javascript:void(0)" onclick="openCookiePreferences()" class="text-muted-luxor">Gerenciar Cookies</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Widget Flutuante WhatsApp (integrado ao CRM) -->
  <div class="luxor-wa-widget">
    <div class="luxor-wa-popup" id="luxorWaPopup" role="dialog" aria-label="Atendimento via WhatsApp">
      <div class="luxor-wa-popup-header">
        <div>
          <strong class="text-white d-block"><i class="bi bi-whatsapp text-success me-2"></i>Atendimento Luxor</strong>
          <small class="text-muted-luxor">Fale agora com um consultor patrimonial</small>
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
            <label for="wa_phone" class="form-label small text-sand mb-1">Seu WhatsApp / Telefone *</label>
            <input type="tel" id="wa_phone" class="form-control form-control-sm luxor-form-control" required placeholder="(27) 99999-9999">
          </div>
          <div class="mb-3">
            <label for="wa_message" class="form-label small text-sand mb-1">Mensagem</label>
            <textarea id="wa_message" rows="2" class="form-control form-control-sm luxor-form-control" required><?= e($waDefaultMsg) ?></textarea>
          </div>
          <p class="text-muted-luxor mb-2" style="font-size:.7rem;">
            Ao continuar, você concorda com nossa <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a> (LGPD).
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

  <!-- Banner de Cookies LGPD -->
  <div class="luxor-cookie-banner" id="luxorCookieBanner" role="region" aria-label="Aviso de Cookies">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
      <div class="small text-sand">
        <strong class="text-white d-block mb-1"><i class="bi bi-shield-check text-gold me-1"></i>Privacidade e Cookies (LGPD)</strong>
        Utilizamos cookies essenciais e analíticos para melhorar sua experiência, lembrar suas preferências e mensurar o desempenho do portal. Saiba mais em nossa
        <a href="<?= url('/politica-de-cookies') ?>">Política de Cookies</a> e <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a>.
      </div>
      <div class="d-flex flex-shrink-0 gap-2">
        <button type="button" class="btn btn-luxor-outline btn-sm" onclick="setLuxorCookieConsent('essential')">Apenas essenciais</button>
        <button type="button" class="btn btn-luxor-gold btn-sm" onclick="setLuxorCookieConsent('all')">Aceitar todos</button>
      </div>
    </div>
  </div>

  <!-- Lightbox de Imagens -->
  <div class="luxor-lightbox" id="luxorLightbox" role="dialog" aria-label="Imagem ampliada">
    <img id="luxorLightboxImg" src="" alt="Visualização ampliada">
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= asset('/assets/js/site.js') ?>"></script>
</body>
</html>
