<?php
/** @var array $cities */
/** @var array $propertyTypes */
/** @var array $breadcrumbs */
?>

<section class="lx-hero" style="min-height:48vh;padding-bottom:3.5rem;background-image:url('<?= asset('/assets/img/owner-capture.jpg') ?>');">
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
    <div class="luxor-kicker">Captação de Proprietários</div>
    <h1 class="display-3 mb-3">QUER VENDER SEU IMÓVEL?</h1>
    <p class="font-serif fs-3 text-gold mb-3" style="font-style:italic;">“Seu imóvel merece uma estratégia de venda profissional.”</p>
    <p class="lx-hero-subtitle mb-0">
      Representamos proprietários que buscam agilidade, proteção patrimonial, apresentação impecável e negociação conduzida com total transparência e sigilo.
    </p>
  </div>
</section>

<section class="luxor-section" id="cadastro-proprietario">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <div class="luxor-kicker">Método Luxor de Venda</div>
        <h2 class="h2 mb-4">Por que confiar o seu patrimônio à Luxor?</h2>

        <div class="d-flex gap-3 mb-4">
          <div class="luxor-pillar-icon flex-shrink-0 mb-0"><i class="bi bi-bullseye"></i></div>
          <div>
            <h3 class="h5 mb-1">1. Precificação Técnica Real</h3>
            <p class="small text-muted-luxor mb-0">Avaliação comparativa baseada em dados reais da região para evitar desvalorização ou tempo excessivo de exposição.</p>
          </div>
        </div>

        <div class="d-flex gap-3 mb-4">
          <div class="luxor-pillar-icon flex-shrink-0 mb-0"><i class="bi bi-camera"></i></div>
          <div>
            <h3 class="h5 mb-1">2. Apresentação de Alto Padrão</h3>
            <p class="small text-muted-luxor mb-0">Posicionamento visual elegante, página dedicada otimizada para o Google e campanhas segmentadas para o perfil certo.</p>
          </div>
        </div>

        <div class="d-flex gap-3 mb-4">
          <div class="luxor-pillar-icon flex-shrink-0 mb-0"><i class="bi bi-shield-lock"></i></div>
          <div>
            <h3 class="h5 mb-1">3. Compradores Qualificados</h3>
            <p class="small text-muted-luxor mb-0">Filtragem prévia de interessados, visitas organizadas e acompanhamento transparente diretamente no nosso CRM.</p>
          </div>
        </div>

        <div class="luxor-panel mt-4">
          <h3 class="h5 text-gold mb-2">Prefere conversar diretamente?</h3>
          <p class="small text-sand mb-3">Nossa diretoria atende proprietários com total confidencialidade pelo WhatsApp.</p>
          <button type="button" class="btn btn-luxor-whatsapp w-100" onclick="toggleLuxorWhatsApp('Olá, sou proprietário e gostaria de conversar sobre a venda do meu imóvel com a Luxor.')">
            <i class="bi bi-whatsapp me-2"></i>Falar com a Diretoria no WhatsApp
          </button>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="luxor-panel p-4 p-lg-5">
          <h2 class="h3 mb-1">Cadastre Seu Imóvel para Venda</h2>
          <p class="small text-muted-luxor mb-4">Preencha os dados abaixo. Seu cadastro entra diretamente em nosso CRM comercial com notificação imediata à diretoria.</p>

          <form action="<?= url('/vender-meu-imovel') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="text" name="website_hp" value="" class="d-none" tabindex="-1" autocomplete="off">

            <div class="row g-3">
              <div class="col-md-6">
                <label for="sell_name" class="form-label small text-sand">Nome do proprietário *</label>
                <input type="text" id="sell_name" name="name" value="<?= e(old('name')) ?>" class="form-control luxor-form-control" required placeholder="Seu nome completo">
              </div>
              <div class="col-md-6">
                <label for="sell_phone" class="form-label small text-sand">Telefone / WhatsApp *</label>
                <input type="tel" id="sell_phone" name="phone" value="<?= e(old('phone')) ?>" class="form-control luxor-form-control" required placeholder="(27) 99999-9999">
              </div>
              <div class="col-md-6">
                <label for="sell_email" class="form-label small text-sand">E-mail</label>
                <input type="email" id="sell_email" name="email" value="<?= e(old('email')) ?>" class="form-control luxor-form-control" placeholder="voce@exemplo.com.br">
              </div>
              <div class="col-md-6">
                <label for="sell_type" class="form-label small text-sand">Tipo de imóvel</label>
                <select id="sell_type" name="property_type" class="form-select luxor-form-select">
                  <option value="">Selecione...</option>
                  <?php foreach ($propertyTypes as $t): ?>
                    <option value="<?= e($t['name']) ?>" <?= old('property_type') === $t['name'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label for="sell_city" class="form-label small text-sand">Cidade *</label>
                <input type="text" id="sell_city" name="city" list="luxorCitiesList" value="<?= e(old('city')) ?>" class="form-control luxor-form-control" required placeholder="Ex.: Vitória">
                <datalist id="luxorCitiesList">
                  <?php foreach ($cities as $c): ?>
                    <option value="<?= e($c['name']) ?>">
                  <?php endforeach; ?>
                </datalist>
              </div>
              <div class="col-md-6">
                <label for="sell_neighborhood" class="form-label small text-sand">Bairro</label>
                <input type="text" id="sell_neighborhood" name="neighborhood" value="<?= e(old('neighborhood')) ?>" class="form-control luxor-form-control" placeholder="Ex.: Praia do Canto">
              </div>
              <div class="col-md-4">
                <label for="sell_value" class="form-label small text-sand">Valor pretendido</label>
                <input type="text" id="sell_value" name="estimated_value" value="<?= e(old('estimated_value')) ?>" class="form-control luxor-form-control" placeholder="Ex.: R$ 2.500.000">
              </div>
              <div class="col-md-4">
                <label for="sell_bedrooms" class="form-label small text-sand">Quantidade de quartos</label>
                <input type="number" min="0" max="20" id="sell_bedrooms" name="bedrooms" value="<?= e(old('bedrooms')) ?>" class="form-control luxor-form-control" placeholder="Ex.: 4">
              </div>
              <div class="col-md-4">
                <label for="sell_area" class="form-label small text-sand">Área aproximada (m²)</label>
                <input type="text" id="sell_area" name="area" value="<?= e(old('area')) ?>" class="form-control luxor-form-control" placeholder="Ex.: 220">
              </div>
              <div class="col-12">
                <label for="sell_details" class="form-label small text-sand">Informações adicionais</label>
                <textarea id="sell_details" name="details" rows="4" class="form-control luxor-form-control" placeholder="Conte-nos sobre diferenciais, andar, vista, reforma, documentação ou preferência de horário para contato..."><?= e(old('details')) ?></textarea>
              </div>
              <div class="col-12">
                <label for="sell_photos" class="form-label small text-sand">Enviar fotografias do imóvel (opcional — até 6 imagens JPG/PNG/WebP)</label>
                <input type="file" id="sell_photos" name="photos[]" class="form-control luxor-form-control" accept="image/jpeg,image/png,image/webp" multiple>
                <div class="form-text text-muted-luxor">As fotos são armazenadas com segurança e visualizadas apenas pela equipe comercial autorizada.</div>
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="lgpd_consent" id="sellLgpd" value="1" required>
                  <label class="form-check-label small text-muted-luxor" for="sellLgpd">
                    Concordo com o tratamento dos meus dados pessoais e fotografias enviadas para fins de atendimento comercial, conforme a <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a> (LGPD).
                  </label>
                </div>
              </div>
              <div class="col-12 pt-2">
                <button type="submit" class="btn btn-luxor-gold w-100 py-3">
                  <i class="bi bi-send me-2"></i>Enviar Imóvel para Análise da Luxor
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
