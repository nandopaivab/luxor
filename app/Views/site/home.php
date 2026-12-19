<?php
/** @var array $featuredProperties */
/** @var array $cities */
/** @var array $propertyTypes */
/** @var array $localPages */
/** @var array $settings */

$enableRentals = ($settings['enable_rentals'] ?? '1') === '1';
$tagline = $settings['company_tagline'] ?? 'Seu patrimônio merece uma representação à altura.';
$spotlight = !empty($featuredProperties) ? $featuredProperties[0] : null;
$gridProperties = count($featuredProperties) > 1 ? array_slice($featuredProperties, 1) : [];
?>

<!-- 01. HERO EDITORIAL ARQUITETÔNICO FULL-BLEED -->
<section class="lx-hero" style="background-image: url('<?= asset('/assets/img/hero-luxor.jpg') ?>');">
  <div class="container my-auto">
    <div class="row">
      <div class="col-xl-10">
        <div class="lx-hero-eyebrow">
          <span>01</span>
          <span style="width:42px;height:1px;background:var(--lx-champagne);display:inline-block;"></span>
          <span>LUXOR — NEGÓCIOS IMOBILIÁRIOS</span>
        </div>

        <h1 class="lx-hero-title">
          <?= e($tagline) ?>
        </h1>

        <p class="lx-hero-subtitle">
          Assessoria patrimonial, captação exclusiva e negociações reservadas de imóveis selecionados em Vitória, Vila Velha, Guarapari e regiões nobres.
        </p>

        <div class="d-flex flex-wrap gap-3">
          <a href="<?= url('/vender-meu-imovel') ?>" class="btn btn-luxor-gold">
            Representar Meu Imóvel
          </a>
          <a href="<?= url('/comprar') ?>" class="btn btn-luxor-outline">
            Explorar Portfólio
          </a>
        </div>
      </div>
    </div>

    <!-- Barra de Busca Minimalista em Vidro -->
    <div class="lx-search-dock">
      <form action="<?= url('/imoveis') ?>" method="GET" class="row g-3 align-items-end">
        <div class="col-6 col-lg-2">
          <label for="hero_finalidade" class="lx-dock-label">Modalidade</label>
          <select name="finalidade" id="hero_finalidade" class="form-select">
            <option value="venda">Comprar</option>
            <?php if ($enableRentals): ?>
            <option value="locacao">Alugar</option>
            <?php endif; ?>
            <option value="">Todas</option>
          </select>
        </div>

        <div class="col-6 col-lg-3">
          <label for="hero_tipo" class="lx-dock-label">Tipologia</label>
          <select name="tipo" id="hero_tipo" class="form-select">
            <option value="">Todos os tipos</option>
            <?php foreach ($propertyTypes as $t): ?>
              <option value="<?= (int) $t['id'] ?>"><?= e($t['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-5 col-lg-2">
          <label for="hero_cidade" class="lx-dock-label">Cidade</label>
          <select name="cidade" id="hero_cidade" class="form-select">
            <option value="">Todas as cidades</option>
            <?php foreach ($cities as $c): ?>
              <option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?>/<?= e($c['uf']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-7 col-lg-3">
          <label for="hero_q" class="lx-dock-label">Bairro ou referência</label>
          <input type="search" name="q" id="hero_q" class="form-control" placeholder="Praia do Canto, Interlagos, código...">
        </div>

        <div class="col-lg-2">
          <button type="submit" class="btn btn-luxor-gold w-100 py-2">
            Pesquisar
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Faixa Inferior do Hero -->
  <div class="lx-hero-bottom-bar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
      <span><strong class="text-gold"><?= e($settings['company_creci'] ?? 'CRECI/ES 12.242-J') ?></strong> • Vitória / Espírito Santo</span>
      <span class="d-none d-md-inline">Compra • Venda Estratégica • Avaliação Patrimonial</span>
      <a href="#portfolio-destaque" class="text-gold">Ver Curadoria <i class="bi bi-arrow-down ms-1"></i></a>
    </div>
  </div>
</section>

<!-- 02. CURADORIA EM DESTAQUE (LAYOUT EDITORIAL ASSIMÉTRICO) -->
<section class="luxor-section" id="portfolio-destaque">
  <div class="container">
    <div class="row align-items-end mb-5 g-3">
      <div class="col-lg-7">
        <div class="luxor-kicker">02 • Curadoria Selecionada</div>
        <h2 class="display-4 mb-0">Imóveis em Destaque</h2>
      </div>
      <div class="col-lg-5 text-lg-end">
        <a href="<?= url('/destaques') ?>" class="btn btn-luxor-outline">
          Ver Portfólio Completo <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>

    <?php if ($spotlight): ?>
      <?php
        $spImg = $spotlight['primary_image'] ?: '/assets/img/hero-luxor.jpg';
        $spArea = !empty($spotlight['built_area']) ? $spotlight['built_area'] : ($spotlight['land_area'] ?? null);
        $spPrice = !empty($spotlight['price_on_request'])
            ? 'Valor sob consulta'
            : (!empty($spotlight['price']) ? format_money($spotlight['price']) : format_money($spotlight['rent_price'], true));
      ?>
      <!-- Destaque Signature Panorâmico -->
      <article class="lx-spotlight">
        <a href="<?= url('/imoveis/' . $spotlight['slug']) ?>" class="lx-spotlight-media d-block">
          <img src="<?= asset($spImg) ?>" alt="<?= e($spotlight['title']) ?>" loading="lazy">
          <div class="property-badges">
            <?php if (!empty($spotlight['is_demo'])): ?>
              <span class="luxor-badge luxor-badge-demo">Demonstração</span>
            <?php else: ?>
              <span class="luxor-badge luxor-badge-gold"><?= e($spotlight['badge_label'] ?: 'Seleção Luxor') ?></span>
            <?php endif; ?>
            <span class="luxor-badge luxor-badge-dark"><?= e($spotlight['internal_code']) ?></span>
          </div>
        </a>

        <div class="lx-spotlight-content">
          <div class="property-card-location mb-2">
            <?= e(($spotlight['neighborhood_name'] ? $spotlight['neighborhood_name'] . ' • ' : '') . $spotlight['city_name'] . '/' . $spotlight['uf']) ?>
          </div>
          <h3 class="display-6 mb-3">
            <a href="<?= url('/imoveis/' . $spotlight['slug']) ?>" class="text-white"><?= e($spotlight['title']) ?></a>
          </h3>
          <?php if (!empty($spotlight['subtitle'])): ?>
            <p class="text-sand mb-4"><?= e($spotlight['subtitle']) ?></p>
          <?php endif; ?>

          <div class="fs-4 fw-semibold text-gold mb-4"><?= e($spPrice) ?></div>

          <div class="d-flex flex-wrap gap-4 small text-sand pb-4 mb-4 border-bottom border-gold">
            <?php if ($spArea): ?><span><i class="bi bi-aspect-ratio text-gold me-1"></i><?= e(format_area($spArea)) ?></span><?php endif; ?>
            <?php if ((int) $spotlight['bedrooms'] > 0): ?><span><i class="bi bi-door-open text-gold me-1"></i><?= (int) $spotlight['bedrooms'] ?> quarto(s)</span><?php endif; ?>
            <?php if ((int) $spotlight['suites'] > 0): ?><span><i class="bi bi-gem text-gold me-1"></i><?= (int) $spotlight['suites'] ?> suíte(s)</span><?php endif; ?>
            <span><i class="bi bi-tag text-gold me-1"></i><?= e(purpose_label((string) $spotlight['purpose'])) ?></span>
          </div>

          <div>
            <a href="<?= url('/imoveis/' . $spotlight['slug']) ?>" class="btn btn-luxor-gold">
              Conhecer Imóvel
            </a>
          </div>
        </div>
      </article>
    <?php endif; ?>

    <?php if (!empty($gridProperties)): ?>
      <div class="row g-4">
        <?php foreach ($gridProperties as $property): ?>
          <div class="col-md-6 col-lg-4">
            <?php require LUXOR_ROOT . '/app/Views/site/_property_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- 03. CAPTAÇÃO DE PROPRIETÁRIOS (SPLIT EDITORIAL 50/50) -->
<section class="lx-owner-split">
  <div class="lx-owner-visual" style="background-image: url('<?= asset('/assets/img/owner-capture.jpg') ?>');">
    <div class="lx-owner-visual-caption">
      <div class="luxor-kicker">03 • Para Proprietários</div>
      <h2 class="display-4 mb-3">QUER VENDER SEU IMÓVEL?</h2>
      <p class="font-serif fs-3 text-gold mb-3" style="font-style:italic;">
        “Seu imóvel merece uma estratégia de venda profissional.”
      </p>
      <p class="text-sand mb-4" style="max-width:520px;">
        Diagnóstico preciso de valor, apresentação editorial de alto padrão, qualificação criteriosa de compradores e sigilo absoluto do início ao fechamento.
      </p>
      <div class="d-flex flex-wrap gap-3">
        <a href="<?= url('/vender-meu-imovel') ?>" class="btn btn-luxor-gold">Enviar Imóvel com Fotos</a>
        <a href="<?= url('/avaliacao-de-imoveis') ?>" class="btn btn-luxor-outline">Avaliação Patrimonial</a>
      </div>
    </div>
  </div>

  <div class="lx-owner-form-panel">
    <div class="luxor-kicker">Atendimento Direto à Diretoria</div>
    <h3 class="display-6 mb-2">Solicite uma Conversa Reservada</h3>
    <p class="small text-muted-luxor mb-4">Preencha os dados essenciais para agendar a avaliação e o plano comercial do seu imóvel.</p>

    <form action="<?= url('/vender-meu-imovel') ?>" method="POST">
      <?= csrf_field() ?>
      <input type="text" name="website_hp" value="" class="d-none" tabindex="-1" autocomplete="off">

      <div class="row g-3">
        <div class="col-12">
          <label class="form-label small text-sand">Nome do proprietário *</label>
          <input type="text" name="name" class="form-control luxor-form-control" required placeholder="Seu nome completo">
        </div>
        <div class="col-md-6">
          <label class="form-label small text-sand">WhatsApp / Telefone *</label>
          <input type="tel" name="phone" class="form-control luxor-form-control" required placeholder="(27) 99999-9999">
        </div>
        <div class="col-md-6">
          <label class="form-label small text-sand">Valor pretendido (opcional)</label>
          <input type="text" name="estimated_value" class="form-control luxor-form-control" placeholder="Ex.: R$ 2.500.000">
        </div>
        <div class="col-md-6">
          <label class="form-label small text-sand">Cidade *</label>
          <input type="text" name="city" class="form-control luxor-form-control" required placeholder="Vitória">
        </div>
        <div class="col-md-6">
          <label class="form-label small text-sand">Bairro</label>
          <input type="text" name="neighborhood" class="form-control luxor-form-control" placeholder="Praia do Canto">
        </div>
        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="lgpd_consent" id="homeOwnerLgpd" value="1" required>
            <label class="form-check-label small text-muted-luxor" for="homeOwnerLgpd">
              Autorizo o contato e concordo com a <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a> (LGPD).
            </label>
          </div>
        </div>
        <div class="col-12 pt-1">
          <button type="submit" class="btn btn-luxor-gold w-100">Iniciar Captação Estratégica</button>
        </div>
      </div>
    </form>
  </div>
</section>

<!-- 04. MANIFESTO & DIFERENCIAIS EM GRADE ARQUITETÔNICA -->
<section class="luxor-section">
  <div class="container">
    <div class="row g-5 align-items-end mb-5">
      <div class="col-lg-6">
        <div class="luxor-kicker">04 • A Experiência Luxor</div>
        <h2 class="display-4 mb-0">Representação patrimonial orientada por método e transparência</h2>
      </div>
      <div class="col-lg-6">
        <p class="text-sand mb-3">
          Conduzida por <strong>Fernando Paiva Bezerra (CRECI/ES 11880-F)</strong> sob registro <strong><?= e($settings['company_creci'] ?? 'CRECI/ES 12.242-J') ?></strong>, a Luxor combina leitura técnica de mercado, CRM comercial estruturado e relacionamento direto com cada cliente.
        </p>
        <a href="<?= url('/sobre') ?>" class="text-gold small text-uppercase fw-semibold" style="letter-spacing:.18em;">
          Conheça nossa história <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>

    <div class="lx-architect-grid">
      <div class="lx-architect-cell">
        <div class="lx-cell-num">I • CREDIBILIDADE</div>
        <h3 class="h3 mb-2">Segurança Jurídica</h3>
        <p class="small text-muted-luxor mb-0">Verificação documental minuciosa e suporte estruturado para negociações sólidas e transparentes.</p>
      </div>
      <div class="lx-architect-cell">
        <div class="lx-cell-num">II • EXCLUSIVIDADE</div>
        <h3 class="h3 mb-2">Curadoria Rigorosa</h3>
        <p class="small text-muted-luxor mb-0">Ativos selecionados por arquitetura, localização nobre, vista e real potencial de valorização.</p>
      </div>
      <div class="lx-architect-cell">
        <div class="lx-cell-num">III • ESTRATÉGIA</div>
        <h3 class="h3 mb-2">Valorização Patrimonial</h3>
        <p class="small text-muted-luxor mb-0">Precificação comparativa baseada em fechamentos reais, preservando a liquidez do seu imóvel.</p>
      </div>
      <div class="lx-architect-cell">
        <div class="lx-cell-num">IV • DISCRIÇÃO</div>
        <h3 class="h3 mb-2">Atendimento Privativo</h3>
        <p class="small text-muted-luxor mb-0">Qualificação prévia de interessados, visitas organizadas e acompanhamento contínuo via CRM.</p>
      </div>
    </div>
  </div>
</section>

<!-- 05. CORRETORES E CONSULTORES PATRIMONIAIS -->
<?php if (!empty($brokers)): ?>
<section class="luxor-section bg-graphite border-top border-gold" id="corretores">
  <div class="container">
    <div class="row align-items-end mb-5 g-3">
      <div class="col-lg-7">
        <div class="luxor-kicker">05 • Atendimento Especializado</div>
        <h2 class="display-4 mb-0">Corretores Responsáveis</h2>
      </div>
      <div class="col-lg-5 text-lg-end">
        <a href="<?= url('/sobre') ?>" class="btn btn-luxor-outline">
          Conhecer a Equipe <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>

    <div class="row g-4">
      <?php foreach ($brokers as $broker): ?>
        <?php
          $hasPhoto = !empty($broker['photo']) || !empty($broker['avatar']);
          $brokerPhoto = $broker['photo'] ?: ($broker['avatar'] ?: '');
        ?>
        <div class="col-lg-6">
          <div class="d-flex flex-column flex-sm-row border border-gold h-100 overflow-hidden" style="background:var(--lx-onyx);">
            <div class="flex-shrink-0" style="width:100%;max-width:210px;min-height:240px;background:var(--lx-graphite-soft);">
              <?php if ($hasPhoto): ?>
                <img src="<?= asset($brokerPhoto) ?>" alt="<?= e($broker['name']) ?> — <?= e($broker['creci']) ?>" style="width:100%;height:100%;object-fit:cover;object-position:top center;" loading="lazy">
              <?php else: ?>
                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 text-center">
                  <img src="<?= asset('/assets/img/logo-symbol.png') ?>" alt="Luxor" style="height:48px;opacity:.75;" loading="lazy">
                  <small class="text-muted-luxor mt-2">Foto pelo Painel</small>
                </div>
              <?php endif; ?>
            </div>
            <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
              <div>
                <div class="small text-gold text-uppercase fw-semibold mb-1" style="letter-spacing:.18em;"><?= e($broker['creci']) ?></div>
                <h3 class="h3 mb-2"><?= e($broker['name']) ?></h3>
                <?php if (!empty($broker['specialty'])): ?>
                  <div class="small text-white mb-2"><?= e($broker['specialty']) ?></div>
                <?php endif; ?>
                <?php if (!empty($broker['bio'])): ?>
                  <p class="small text-muted-luxor mb-3"><?= e($broker['bio']) ?></p>
                <?php endif; ?>
              </div>
              <div class="d-flex flex-wrap gap-2 pt-2">
                <?php if (!empty($broker['whatsapp'])): ?>
                  <a href="<?= e(whatsapp_url($broker['whatsapp'], 'Olá ' . $broker['name'] . ', encontrei seu perfil no site da Luxor Negócios Imobiliários e gostaria de atendimento.')) ?>" target="_blank" rel="noopener" class="btn btn-luxor-whatsapp btn-sm py-2 px-3">
                    <i class="bi bi-whatsapp me-1"></i>WhatsApp
                  </a>
                <?php endif; ?>
                <a href="<?= url('/contato') ?>" class="btn btn-luxor-outline btn-sm py-2 px-3">Agendar Reunião</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 06. ATUAÇÃO REGIONAL NO ESPÍRITO SANTO (SEO LOCAL) -->
<?php if (!empty($localPages)): ?>
<section class="luxor-section-sm border-top border-gold">
  <div class="container">
    <div class="luxor-kicker">06 • Inteligência Regional</div>
    <h2 class="h2 mb-4">Mercados e Bairros de Atuação</h2>
    <div class="row g-3">
      <?php foreach ($localPages as $lp): ?>
        <div class="col-md-6 col-lg-4">
          <a href="<?= url('/' . $lp['slug']) ?>" class="d-flex justify-content-between align-items-start gap-3 p-4 border border-gold h-100" style="background:var(--lx-onyx);">
            <div>
              <strong class="text-white d-block mb-1"><?= e($lp['title']) ?></strong>
              <span class="small text-muted-luxor"><?= e(mb_substr((string) ($lp['subtitle'] ?? ''), 0, 96)) ?></span>
            </div>
            <i class="bi bi-arrow-up-right text-gold flex-shrink-0"></i>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CHAMADA FINAL -->
<section class="luxor-section-sm border-top border-gold">
  <div class="container">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4 py-3">
      <div>
        <div class="luxor-kicker">Contato Direto</div>
        <h2 class="display-6 mb-1">Agende um atendimento reservado com a Luxor</h2>
        <p class="text-sand mb-0">Estamos à disposição para orientar sua compra, venda ou avaliação patrimonial.</p>
      </div>
      <div class="d-flex flex-wrap gap-3">
        <button type="button" class="btn btn-luxor-whatsapp" onclick="toggleLuxorWhatsApp()">
          <i class="bi bi-whatsapp me-2"></i>Conversar no WhatsApp
        </button>
        <a href="<?= url('/contato') ?>" class="btn btn-luxor-outline">Enviar Mensagem</a>
      </div>
    </div>
  </div>
</section>
