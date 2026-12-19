<?php
/** @var array $featuredProperties */
/** @var array $cities */
/** @var array $propertyTypes */
/** @var array $localPages */
/** @var array $settings */

$enableRentals = ($settings['enable_rentals'] ?? '1') === '1';
$companyWhatsapp = $settings['company_whatsapp'] ?? '5527996968825';
$tagline = $settings['company_tagline'] ?? 'Seu patrimônio merece uma representação à altura.';
?>

<!-- HERO BANNER DE IMPACTO -->
<section class="luxor-hero" style="background-image: url('<?= asset('/assets/img/hero-luxor.jpg') ?>');">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-9">
        <div class="luxor-kicker">LUXOR — NEGÓCIOS IMOBILIÁRIOS • <?= e($settings['company_creci'] ?? 'CRECI/ES 12.242-J') ?></div>
        <h1 class="luxor-hero-title">
          <?= e($tagline) ?>
        </h1>
        <p class="luxor-hero-lead">
          Curadoria imobiliária de alto padrão, avaliação patrimonial rigorosa e estratégia comercial reservada para proprietários, famílias e investidores no Espírito Santo.
        </p>
        <div class="d-flex flex-wrap gap-3 mb-5">
          <a href="<?= url('/vender-meu-imovel') ?>" class="btn btn-luxor-gold">
            <i class="bi bi-building-up me-2"></i>Quero Vender Meu Imóvel
          </a>
          <a href="<?= url('/comprar') ?>" class="btn btn-luxor-outline">
            <i class="bi bi-search me-2"></i>Explorar Portfólio
          </a>
        </div>
      </div>
    </div>

    <!-- CAMPO DE PESQUISA DE IMÓVEIS -->
    <div class="luxor-search-box">
      <form action="<?= url('/imoveis') ?>" method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
          <label for="hero_finalidade" class="form-label small text-gold text-uppercase mb-1" style="letter-spacing:.12em;">Finalidade</label>
          <select name="finalidade" id="hero_finalidade" class="form-select luxor-form-select">
            <option value="venda">Comprar</option>
            <?php if ($enableRentals): ?>
            <option value="locacao">Alugar</option>
            <?php endif; ?>
            <option value="">Todas</option>
          </select>
        </div>

        <div class="col-md-3">
          <label for="hero_tipo" class="form-label small text-gold text-uppercase mb-1" style="letter-spacing:.12em;">Tipo de Imóvel</label>
          <select name="tipo" id="hero_tipo" class="form-select luxor-form-select">
            <option value="">Todos os tipos</option>
            <?php foreach ($propertyTypes as $t): ?>
              <option value="<?= (int) $t['id'] ?>"><?= e($t['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-2">
          <label for="hero_cidade" class="form-label small text-gold text-uppercase mb-1" style="letter-spacing:.12em;">Cidade</label>
          <select name="cidade" id="hero_cidade" class="form-select luxor-form-select">
            <option value="">Todas as cidades</option>
            <?php foreach ($cities as $c): ?>
              <option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?>/<?= e($c['uf']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label for="hero_q" class="form-label small text-gold text-uppercase mb-1" style="letter-spacing:.12em;">Bairro, código ou palavra-chave</label>
          <input type="search" name="q" id="hero_q" class="form-control luxor-form-control" placeholder="Ex.: Praia do Canto, Jardins Veneza...">
        </div>

        <div class="col-md-2">
          <button type="submit" class="btn btn-luxor-gold w-100 py-2" style="height:46px;">
            <i class="bi bi-search me-1"></i>Buscar
          </button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- IMÓVEIS EM DESTAQUE -->
<section class="luxor-section">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
      <div>
        <div class="luxor-kicker">Portfólio Selecionado</div>
        <h2 class="display-5 mb-0">Imóveis em Destaque</h2>
      </div>
      <a href="<?= url('/destaques') ?>" class="btn btn-luxor-outline btn-sm">
        Ver todos os destaques <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>

    <?php if (empty($featuredProperties)): ?>
      <div class="luxor-panel text-center py-5">
        <p class="text-sand mb-3">Novas oportunidades selecionadas estão sendo preparadas pela nossa equipe.</p>
        <a href="<?= url('/contato') ?>" class="btn btn-luxor-gold">Solicitar Atendimento Privativo</a>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($featuredProperties as $property): ?>
          <div class="col-md-6 col-lg-4">
            <?php require LUXOR_ROOT . '/app/Views/site/_property_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- SEÇÃO ESPECIAL PARA PROPRIETÁRIOS: QUER VENDER SEU IMÓVEL? -->
<section class="luxor-section owner-cta-section" style="background-image: url('<?= asset('/assets/img/owner-capture.jpg') ?>');">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <div class="luxor-kicker">Captação Exclusiva de Proprietários</div>
        <h2 class="display-4 mb-3">QUER VENDER SEU IMÓVEL?</h2>
        <p class="font-serif fs-3 text-gold-light text-gold mb-4" style="font-style:italic;">
          “Seu imóvel merece uma estratégia de venda profissional.”
        </p>
        <p class="text-sand mb-4">
          Na Luxor, cada patrimônio é representado com método: avaliação comparativa fundamentada, apresentação visual de alto padrão, filtragem real de compradores qualificados e condução jurídica segura do início à escritura.
        </p>
        <div class="row g-3 mb-4">
          <div class="col-sm-6">
            <div class="d-flex align-items-start gap-2">
              <i class="bi bi-check2-circle text-gold fs-5"></i>
              <span class="small text-sand">Diagnóstico preciso de valor de mercado</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex align-items-start gap-2">
              <i class="bi bi-check2-circle text-gold fs-5"></i>
              <span class="small text-sand">Exposição qualificada e atendimento reservado</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex align-items-start gap-2">
              <i class="bi bi-check2-circle text-gold fs-5"></i>
              <span class="small text-sand">Relatórios claros sobre interessados e visitas</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex align-items-start gap-2">
              <i class="bi bi-check2-circle text-gold fs-5"></i>
              <span class="small text-sand">Segurança documental em toda a negociação</span>
            </div>
          </div>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= url('/vender-meu-imovel') ?>" class="btn btn-luxor-gold">
            Cadastrar Meu Imóvel Agora
          </a>
          <a href="<?= url('/avaliacao-de-imoveis') ?>" class="btn btn-luxor-outline">
            Solicitar Avaliação Patrimonial
          </a>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="luxor-panel" style="background: rgba(14,14,18,0.92);">
          <h3 class="h4 mb-2">Fale com nossa Diretoria</h3>
          <p class="small text-muted-luxor mb-4">Atendimento sigiloso para proprietários que desejam vender com segurança e valorização.</p>
          <form action="<?= url('/vender-meu-imovel') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="text" name="website_hp" value="" class="d-none" tabindex="-1" autocomplete="off">
            <div class="mb-3">
              <input type="text" name="name" class="form-control luxor-form-control" placeholder="Seu nome completo *" required>
            </div>
            <div class="mb-3">
              <input type="tel" name="phone" class="form-control luxor-form-control" placeholder="Seu WhatsApp / Telefone *" required>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-6">
                <input type="text" name="city" class="form-control luxor-form-control" placeholder="Cidade *" required>
              </div>
              <div class="col-6">
                <input type="text" name="neighborhood" class="form-control luxor-form-control" placeholder="Bairro">
              </div>
            </div>
            <div class="mb-3">
              <input type="text" name="estimated_value" class="form-control luxor-form-control" placeholder="Valor pretendido (opcional)">
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="lgpd_consent" id="homeOwnerLgpd" value="1" required>
              <label class="form-check-label small text-muted-luxor" for="homeOwnerLgpd">
                Concordo com a <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a> (LGPD).
              </label>
            </div>
            <button type="submit" class="btn btn-luxor-gold w-100">Solicitar Contato Estratégico</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- APRESENTAÇÃO INSTITUCIONAL + DIFERENCIAIS -->
<section class="luxor-section bg-graphite">
  <div class="container">
    <div class="row align-items-center g-5 mb-5">
      <div class="col-lg-6">
        <div class="luxor-kicker">Sobre a Luxor</div>
        <h2 class="display-5 mb-3">Credibilidade, discrição e visão patrimonial</h2>
        <p class="text-sand mb-3">
          A <strong>LUXOR — Negócios Imobiliários</strong> nasceu para elevar o padrão da intermediação imobiliária no Espírito Santo. Atuamos com foco em imóveis selecionados, relacionamento de longo prazo com proprietários e assessoria técnica completa para quem compra ou vende.
        </p>
        <p class="text-muted-luxor mb-4">
          Com registro regular <strong><?= e($settings['company_creci'] ?? 'CRECI/ES 12.242-J') ?></strong> e liderança direta do corretor responsável <strong>Fernando Paiva Bezerra (CRECI 11880-F)</strong>, unimos inteligência comercial, CRM estruturado e atendimento verdadeiramente consultivo.
        </p>
        <a href="<?= url('/sobre') ?>" class="btn btn-luxor-outline">Conhecer a Luxor</a>
      </div>

      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-sm-6">
            <div class="luxor-pillar-card">
              <div class="luxor-pillar-icon"><i class="bi bi-shield-check"></i></div>
              <h3 class="h4 mb-2">Segurança Jurídica</h3>
              <p class="small text-muted-luxor mb-0">Análise documental criteriosa e transparência absoluta em cada etapa da negociação.</p>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="luxor-pillar-card">
              <div class="luxor-pillar-icon"><i class="bi bi-gem"></i></div>
              <h3 class="h4 mb-2">Curadoria Exclusiva</h3>
              <p class="small text-muted-luxor mb-0">Portfólio enxuto e selecionado, priorizando qualidade arquitetônica, localização e liquidez.</p>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="luxor-pillar-card">
              <div class="luxor-pillar-icon"><i class="bi bi-graph-up-arrow"></i></div>
              <h3 class="h4 mb-2">Valorização Patrimonial</h3>
              <p class="small text-muted-luxor mb-0">Precificação estratégica baseada em dados reais de mercado para proteger o seu patrimônio.</p>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="luxor-pillar-card">
              <div class="luxor-pillar-icon"><i class="bi bi-person-check"></i></div>
              <h3 class="h4 mb-2">Atendimento Reservado</h3>
              <p class="small text-muted-luxor mb-0">Comunicação ágil, qualificação de visitas e acompanhamento direto do consultor responsável.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- GUIAS LOCAIS DE SEO (LINKS INTERNOS ESTRATÉGICOS) -->
    <?php if (!empty($localPages)): ?>
    <div class="pt-4 border-top border-gold">
      <div class="luxor-kicker">Atuação Regional no Espírito Santo</div>
      <h2 class="h3 mb-4">Explore por Região e Especialidade</h2>
      <div class="row g-3">
        <?php foreach ($localPages as $lp): ?>
          <div class="col-md-6 col-lg-4">
            <a href="<?= url('/' . $lp['slug']) ?>" class="d-block luxor-panel h-100 py-3 px-4" style="transition:border-color .2s;">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong class="text-white"><?= e($lp['title']) ?></strong>
                <i class="bi bi-arrow-up-right text-gold"></i>
              </div>
              <p class="small text-muted-luxor mb-0"><?= e(mb_substr((string) ($lp['subtitle'] ?? ''), 0, 105)) ?></p>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- CHAMADA FINAL PARA CONTATO E WHATSAPP -->
<section class="luxor-section-sm">
  <div class="container">
    <div class="luxor-panel p-4 p-lg-5 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
      <div>
        <div class="luxor-kicker">Atendimento Consultivo</div>
        <h2 class="h2 mb-2">Pronto para dar o próximo passo com segurança?</h2>
        <p class="text-sand mb-0">Converse diretamente com a equipe da Luxor Negócios Imobiliários pelo WhatsApp ou agende uma reunião reservada.</p>
      </div>
      <div class="d-flex flex-wrap gap-3 flex-shrink-0">
        <button type="button" class="btn btn-luxor-whatsapp" onclick="toggleLuxorWhatsApp()">
          <i class="bi bi-whatsapp me-2"></i>Falar no WhatsApp
        </button>
        <a href="<?= url('/contato') ?>" class="btn btn-luxor-outline">
          Enviar Mensagem
        </a>
      </div>
    </div>
  </div>
</section>
