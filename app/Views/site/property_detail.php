<?php
/** @var array $property */
/** @var array $related */
/** @var array $breadcrumbs */
/** @var array $settings */

$images = $property['images'] ?? [];
$mainImage = !empty($images[0]) ? ($images[0]['webp_path'] ?: $images[0]['file_path']) : '/assets/img/hero-luxor.jpg';
$mainAlt = !empty($images[0]['alt_text']) ? $images[0]['alt_text'] : $property['title'];

$propertyUrl = base_url('/imoveis/' . $property['slug']);
$waNumber = $property['broker_whatsapp'] ?: ($settings['company_whatsapp'] ?? '5527996968825');
$waText = "Olá, encontrei este imóvel no site da Luxor e gostaria de obter mais informações.\nCódigo: {$property['internal_code']}\nImóvel: {$property['title']}\nLink: {$propertyUrl}";

$displayPrice = !empty($property['price_on_request'])
    ? 'Valor sob consulta'
    : (!empty($property['price'])
        ? format_money($property['price'])
        : (!empty($property['rent_price']) ? format_money($property['rent_price']) . '/mês' : 'Valor sob consulta'));

$highlights = array_values(array_filter(array_map('trim', explode("\n", (string) ($property['highlights'] ?? '')))));
?>

<section class="luxor-page-header py-4">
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

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
      <div>
        <div class="d-flex flex-wrap gap-2 mb-2">
          <span class="luxor-badge luxor-badge-gold"><?= e($property['internal_code']) ?></span>
          <span class="luxor-badge luxor-badge-dark"><?= e(purpose_label((string) $property['purpose'])) ?></span>
          <span class="luxor-badge luxor-badge-dark"><?= e($property['type_name']) ?></span>
          <span class="luxor-badge luxor-badge-dark"><?= e(property_status_label((string) $property['status'])) ?></span>
          <?php if (!empty($property['is_demo'])): ?>
            <span class="luxor-badge luxor-badge-demo">Imóvel Demonstrativo</span>
          <?php endif; ?>
        </div>
        <h1 class="display-5 mb-1"><?= e($property['title']) ?></h1>
        <p class="text-sand mb-0">
          <i class="bi bi-geo-alt text-gold me-1"></i>
          <?= e(trim(($property['neighborhood_name'] ? $property['neighborhood_name'] . ' — ' : '') . $property['city_name'] . '/' . ($property['city_uf'] ?? $property['uf'] ?? 'ES'))) ?>
        </p>
      </div>

      <div class="text-lg-end">
        <?php if (!empty($property['previous_price']) && (float) $property['previous_price'] > (float) ($property['price'] ?? 0)): ?>
          <div class="small text-muted-luxor text-decoration-line-through"><?= e(format_money($property['previous_price'])) ?></div>
        <?php endif; ?>
        <div class="font-serif display-6 text-gold fw-semibold lh-1"><?= e($displayPrice) ?></div>
        <?php if (!empty($property['rent_price']) && !empty($property['price'])): ?>
          <div class="small text-sand mt-1">Locação: <?= e(format_money($property['rent_price'])) ?>/mês</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="luxor-section-sm">
  <div class="container">
    <?php if (!empty($property['is_demo'])): ?>
      <div class="alert alert-warning border-0 mb-4">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Registro Demonstrativo:</strong> Este imóvel foi cadastrado apenas para demonstração das funcionalidades do portal, galeria, SEO estruturado e CRM. Ele pode ser editado ou removido no Painel Administrativo.
      </div>
    <?php endif; ?>

    <div class="row g-5">
      <!-- Coluna Principal: Galeria, Ficha Técnica, Descrição, Mapa, Vídeo -->
      <div class="col-lg-8">
        <!-- Galeria -->
        <div class="mb-4">
          <div class="property-gallery-main">
            <img id="propertyMainImage" src="<?= asset($mainImage) ?>" alt="<?= e($mainAlt) ?>">
          </div>
          <?php if (count($images) > 1): ?>
          <div class="property-thumbs">
            <?php foreach ($images as $idx => $img): ?>
              <?php $src = $img['webp_path'] ?: $img['file_path']; ?>
              <button type="button" class="property-thumb <?= $idx === 0 ? 'active' : '' ?>" data-src="<?= asset($src) ?>" data-alt="<?= e($img['alt_text'] ?: $property['title']) ?>">
                <img src="<?= asset($src) ?>" alt="<?= e($img['alt_text'] ?: $property['title']) ?>" loading="lazy">
              </button>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <!-- Ficha Técnica -->
        <div class="luxor-panel mb-4">
          <h2 class="h4 text-gold mb-3">Especificações do Imóvel</h2>
          <div class="row g-3 text-center text-sm-start">
            <?php if (!empty($property['built_area'])): ?>
            <div class="col-6 col-sm-3">
              <div class="small text-muted-luxor">Área Construída</div>
              <div class="fs-5 text-white fw-semibold"><?= e(format_area($property['built_area'])) ?></div>
            </div>
            <?php endif; ?>
            <?php if (!empty($property['land_area'])): ?>
            <div class="col-6 col-sm-3">
              <div class="small text-muted-luxor">Área do Terreno</div>
              <div class="fs-5 text-white fw-semibold"><?= e(format_area($property['land_area'])) ?></div>
            </div>
            <?php endif; ?>
            <?php if ((int) $property['bedrooms'] > 0): ?>
            <div class="col-6 col-sm-3">
              <div class="small text-muted-luxor">Quartos</div>
              <div class="fs-5 text-white fw-semibold"><?= (int) $property['bedrooms'] ?></div>
            </div>
            <?php endif; ?>
            <?php if ((int) $property['suites'] > 0): ?>
            <div class="col-6 col-sm-3">
              <div class="small text-muted-luxor">Suítes</div>
              <div class="fs-5 text-white fw-semibold"><?= (int) $property['suites'] ?></div>
            </div>
            <?php endif; ?>
            <?php if ((int) $property['bathrooms'] > 0): ?>
            <div class="col-6 col-sm-3">
              <div class="small text-muted-luxor">Banheiros</div>
              <div class="fs-5 text-white fw-semibold"><?= (int) $property['bathrooms'] ?></div>
            </div>
            <?php endif; ?>
            <?php if ((int) $property['parking_spaces'] > 0): ?>
            <div class="col-6 col-sm-3">
              <div class="small text-muted-luxor">Vagas</div>
              <div class="fs-5 text-white fw-semibold"><?= (int) $property['parking_spaces'] ?></div>
            </div>
            <?php endif; ?>
            <?php if (!empty($property['condo_fee'])): ?>
            <div class="col-6 col-sm-3">
              <div class="small text-muted-luxor">Condomínio</div>
              <div class="fs-6 text-white fw-semibold"><?= e(format_money($property['condo_fee'])) ?>/mês</div>
            </div>
            <?php endif; ?>
            <?php if (!empty($property['iptu_annual'])): ?>
            <div class="col-6 col-sm-3">
              <div class="small text-muted-luxor">IPTU Anual</div>
              <div class="fs-6 text-white fw-semibold"><?= e(format_money($property['iptu_annual'])) ?></div>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Descrição Completa -->
        <div class="luxor-panel mb-4 luxor-prose">
          <h2 class="h3 mt-0">Descrição Completa</h2>
          <?php if (!empty($property['subtitle'])): ?>
            <p class="lead text-white"><?= e($property['subtitle']) ?></p>
          <?php endif; ?>
          <?= $property['description'] ?>

          <?php if (!empty($highlights)): ?>
            <h3>Principais Destaques</h3>
            <ul>
              <?php foreach ($highlights as $hl): ?>
                <li><?= e($hl) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <!-- Características e Diferenciais -->
        <?php if (!empty($property['features'])): ?>
        <div class="luxor-panel mb-4">
          <h2 class="h4 text-gold mb-3">Características e Diferenciais</h2>
          <div class="row g-2">
            <?php foreach ($property['features'] as $feat): ?>
              <div class="col-sm-6 col-md-4">
                <div class="d-flex align-items-center gap-2 small text-sand">
                  <i class="bi <?= e($feat['icon'] ?: 'bi-check2-circle') ?> text-gold"></i>
                  <span><?= e($feat['name']) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Vídeo / Tour Virtual -->
        <?php if (!empty($property['video_url']) || !empty($property['virtual_tour_url'])): ?>
        <div class="luxor-panel mb-4">
          <h2 class="h4 text-gold mb-3">Apresentação em Vídeo e Tour Virtual</h2>
          <?php if (!empty($property['video_url'])): ?>
            <div class="ratio ratio-16x9 rounded overflow-hidden border border-gold mb-3">
              <iframe src="<?= e($property['video_url']) ?>" title="Vídeo de <?= e($property['title']) ?>" allowfullscreen loading="lazy"></iframe>
            </div>
          <?php endif; ?>
          <?php if (!empty($property['virtual_tour_url'])): ?>
            <a href="<?= e($property['virtual_tour_url']) ?>" target="_blank" rel="noopener" class="btn btn-luxor-outline btn-sm">
              <i class="bi bi-badge-vr me-2"></i>Abrir Tour Virtual 360°
            </a>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Mapa de Localização -->
        <?php if (!empty($property['latitude']) && !empty($property['longitude'])): ?>
        <div class="luxor-panel mb-4">
          <h2 class="h4 text-gold mb-2">Localização Aproximada</h2>
          <p class="small text-muted-luxor mb-3">
            <?= e(trim(($property['address'] ? $property['address'] . ' — ' : '') . ($property['neighborhood_name'] ? $property['neighborhood_name'] . ', ' : '') . $property['city_name'] . '/' . $property['uf'])) ?>
          </p>
          <div class="ratio ratio-16x9 rounded overflow-hidden border border-gold">
            <iframe
              src="https://maps.google.com/maps?q=<?= e($property['latitude']) ?>,<?= e($property['longitude']) ?>&z=15&output=embed"
              title="Mapa de localização"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <!-- Coluna Lateral: Formulário de Interesse + WhatsApp Contextualizado + Corretor -->
      <div class="col-lg-4">
        <div class="luxor-panel sticky-lg-top" style="top:105px;" id="formulario-interesse">
          <div class="luxor-kicker">Atendimento Exclusivo</div>
          <h2 class="h4 mb-2">Tenho Interesse neste Imóvel</h2>
          <p class="small text-muted-luxor mb-3">Receba dossiê completo, agenda de visita reservada e condições comerciais.</p>

          <form action="<?= url('/imoveis/' . $property['slug'] . '/interesse') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="text" name="website_hp" value="" class="d-none" tabindex="-1" autocomplete="off">

            <div class="mb-3">
              <label for="int_name" class="form-label small text-sand">Seu nome *</label>
              <input type="text" id="int_name" name="name" value="<?= e(old('name')) ?>" class="form-control luxor-form-control" required placeholder="Nome completo">
            </div>
            <div class="mb-3">
              <label for="int_phone" class="form-label small text-sand">Telefone / WhatsApp *</label>
              <input type="tel" id="int_phone" name="phone" value="<?= e(old('phone')) ?>" class="form-control luxor-form-control" required placeholder="(27) 99999-9999">
            </div>
            <div class="mb-3">
              <label for="int_email" class="form-label small text-sand">E-mail</label>
              <input type="email" id="int_email" name="email" value="<?= e(old('email')) ?>" class="form-control luxor-form-control" placeholder="voce@exemplo.com.br">
            </div>
            <div class="mb-3">
              <label for="int_msg" class="form-label small text-sand">Mensagem</label>
              <textarea id="int_msg" name="message" rows="3" class="form-control luxor-form-control"><?= e(old('message', "Olá, gostaria de receber mais informações e agendar uma visita para o imóvel {$property['internal_code']}.")) ?></textarea>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="lgpd_consent" id="intLgpd" value="1" required>
              <label class="form-check-label small text-muted-luxor" for="intLgpd">
                Autorizo o contato e o tratamento dos meus dados conforme a <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a> (LGPD).
              </label>
            </div>
            <button type="submit" class="btn btn-luxor-gold w-100 mb-2">Solicitar Informações</button>
          </form>

          <div class="text-center my-2 small text-muted-luxor">ou atendimento imediato</div>

          <button type="button"
                  class="btn btn-luxor-whatsapp w-100 mb-2"
                  onclick="toggleLuxorWhatsApp(<?= e(json_encode($waText)) ?>, <?= (int) $property['id'] ?>)">
            <i class="bi bi-whatsapp me-2"></i>WhatsApp (Registrar e Conversar)
          </button>

          <a href="<?= e(whatsapp_url($waNumber, $waText)) ?>" target="_blank" rel="noopener" class="btn btn-luxor-outline w-100 btn-sm">
            Abrir direto no WhatsApp
          </a>

          <?php if (!empty($property['broker_name'])): ?>
          <div class="mt-4 pt-3 border-top border-gold d-flex align-items-center gap-3">
            <img src="<?= asset($property['broker_photo'] ?: '/assets/img/corretor-fernando.webp') ?>" alt="<?= e($property['broker_name']) ?>" class="rounded-circle border border-gold" style="width:56px;height:56px;object-fit:cover;" loading="lazy">
            <div>
              <div class="small text-muted-luxor">Corretor Responsável</div>
              <strong class="text-white d-block"><?= e($property['broker_name']) ?></strong>
              <small class="text-gold"><?= e($property['broker_creci'] ?? '') ?></small>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Imóveis Relacionados -->
    <?php if (!empty($related)): ?>
    <div class="mt-5 pt-5 border-top border-gold">
      <div class="luxor-kicker">Continue Explorando</div>
      <h2 class="h2 mb-4">Outras Oportunidades Selecionadas</h2>
      <div class="row g-4">
        <?php foreach ($related as $property): ?>
          <div class="col-md-6 col-lg-4">
            <?php require LUXOR_ROOT . '/app/Views/site/_property_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
