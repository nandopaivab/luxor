<?php
/** @var array $cities */
/** @var array $propertyTypes */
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
    <div class="luxor-kicker">Inteligência Patrimonial</div>
    <h1 class="display-4 mb-2">Avaliação de Imóveis</h1>
    <p class="text-sand lead mb-0" style="max-width:740px;">
      Descubra o real valor de mercado do seu imóvel com metodologia comparativa, leitura de liquidez e total discrição.
    </p>
  </div>
</section>

<section class="luxor-section" id="form-avaliacao">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <h2 class="h2 mb-3">Precificação correta protege seu patrimônio</h2>
        <p class="text-sand mb-4">
          Uma avaliação criteriosa considera muito mais do que a média do metro quadrado: avaliamos micro-localização, vista definitiva, posição solar, padrão de acabamento, demanda ativa na carteira e histórico de liquidez do bairro.
        </p>
        <div class="luxor-panel mb-4">
          <h3 class="h5 text-gold mb-3">O que entregamos na avaliação</h3>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small text-sand">
            <li><i class="bi bi-check2-circle text-gold me-2"></i>Estudo comparativo com imóveis equivalentes no mesmo bairro</li>
            <li><i class="bi bi-check2-circle text-gold me-2"></i>Faixa recomendada de preço para máxima liquidez e valorização</li>
            <li><i class="bi bi-check2-circle text-gold me-2"></i>Recomendações de apresentação e plano estratégico de venda</li>
            <li><i class="bi bi-check2-circle text-gold me-2"></i>Atendimento sigiloso por corretor credenciado (CRECI/ES)</li>
          </ul>
        </div>
        <a href="<?= url('/avaliacao-de-imoveis-em-vitoria') ?>" class="small text-gold">
          Saiba mais sobre Avaliação de Imóveis em Vitória <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>

      <div class="col-lg-7">
        <div class="luxor-panel p-4 p-lg-5">
          <h2 class="h3 mb-1">Solicitar Avaliação do Meu Imóvel</h2>
          <p class="small text-muted-luxor mb-4">Preencha os dados essenciais para agendar a análise técnica com a equipe Luxor.</p>

          <form action="<?= url('/avaliacao-de-imoveis') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="text" name="website_hp" value="" class="d-none" tabindex="-1" autocomplete="off">

            <div class="row g-3">
              <div class="col-md-6">
                <label for="av_name" class="form-label small text-sand">Seu nome *</label>
                <input type="text" id="av_name" name="name" value="<?= e(old('name')) ?>" class="form-control luxor-form-control" required>
              </div>
              <div class="col-md-6">
                <label for="av_phone" class="form-label small text-sand">Telefone / WhatsApp *</label>
                <input type="tel" id="av_phone" name="phone" value="<?= e(old('phone')) ?>" class="form-control luxor-form-control" required>
              </div>
              <div class="col-md-6">
                <label for="av_email" class="form-label small text-sand">E-mail</label>
                <input type="email" id="av_email" name="email" value="<?= e(old('email')) ?>" class="form-control luxor-form-control">
              </div>
              <div class="col-md-6">
                <label for="av_type" class="form-label small text-sand">Tipo de imóvel</label>
                <select id="av_type" name="property_type" class="form-select luxor-form-select">
                  <option value="">Selecione...</option>
                  <?php foreach ($propertyTypes as $t): ?>
                    <option value="<?= e($t['name']) ?>"><?= e($t['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label for="av_city" class="form-label small text-sand">Cidade *</label>
                <input type="text" id="av_city" name="city" list="avCitiesList" value="<?= e(old('city')) ?>" class="form-control luxor-form-control" required placeholder="Ex.: Vitória">
                <datalist id="avCitiesList">
                  <?php foreach ($cities as $c): ?>
                    <option value="<?= e($c['name']) ?>">
                  <?php endforeach; ?>
                </datalist>
              </div>
              <div class="col-md-6">
                <label for="av_neighborhood" class="form-label small text-sand">Bairro</label>
                <input type="text" id="av_neighborhood" name="neighborhood" value="<?= e(old('neighborhood')) ?>" class="form-control luxor-form-control" placeholder="Ex.: Praia do Canto">
              </div>
              <div class="col-md-4">
                <label for="av_area" class="form-label small text-sand">Área aproximada (m²)</label>
                <input type="text" id="av_area" name="area" value="<?= e(old('area')) ?>" class="form-control luxor-form-control">
              </div>
              <div class="col-md-4">
                <label for="av_bedrooms" class="form-label small text-sand">Quartos</label>
                <input type="number" min="0" max="20" id="av_bedrooms" name="bedrooms" value="<?= e(old('bedrooms')) ?>" class="form-control luxor-form-control">
              </div>
              <div class="col-md-4">
                <label for="av_value" class="form-label small text-sand">Expectativa de valor</label>
                <input type="text" id="av_value" name="estimated_value" value="<?= e(old('estimated_value')) ?>" class="form-control luxor-form-control" placeholder="Opcional">
              </div>
              <div class="col-12">
                <label for="av_details" class="form-label small text-sand">Observações sobre o imóvel</label>
                <textarea id="av_details" name="details" rows="3" class="form-control luxor-form-control" placeholder="Informe detalhes relevantes como padrão de acabamento, reformas, vagas ou finalidade da avaliação."><?= e(old('details')) ?></textarea>
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="lgpd_consent" id="avLgpd" value="1" required>
                  <label class="form-check-label small text-muted-luxor" for="avLgpd">
                    Autorizo o contato e tratamento dos dados informados conforme a <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a> (LGPD).
                  </label>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-luxor-gold w-100 py-3">Solicitar Avaliação Profissional</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
