<?php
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
    <div class="luxor-kicker">Canais de Atendimento</div>
    <h1 class="display-4 mb-2">Fale com a Luxor</h1>
    <p class="text-sand lead mb-0">Atendimento consultivo, discreto e ágil para compradores, proprietários e investidores.</p>
  </div>
</section>

<section class="luxor-section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <div class="luxor-panel mb-4">
          <h2 class="h4 text-gold mb-3">Informações Institucionais</h2>
          <ul class="list-unstyled d-flex flex-column gap-3 mb-4 text-sand">
            <li>
              <small class="d-block text-muted-luxor text-uppercase">Empresa & Registro</small>
              <strong class="text-white"><?= e($settings['company_legal_name'] ?? 'Luxor Empreendimentos Imobiliários') ?></strong><br>
              <span class="text-gold"><?= e($settings['company_creci'] ?? 'CRECI/ES 12.242-J') ?></span>
            </li>
            <li>
              <small class="d-block text-muted-luxor text-uppercase">Telefone / WhatsApp</small>
              <a href="tel:<?= e(clean_phone($settings['company_phone'] ?? '')) ?>" class="fs-5 text-white"><?= e($settings['company_phone'] ?? '(27) 9.9696-8825') ?></a>
            </li>
            <li>
              <small class="d-block text-muted-luxor text-uppercase">E-mail</small>
              <a href="mailto:<?= e($settings['company_email'] ?? '') ?>" class="text-white"><?= e($settings['company_email'] ?? 'contato@imoveisluxor.com.br') ?></a>
            </li>
            <li>
              <small class="d-block text-muted-luxor text-uppercase">Localização & Horário</small>
              <span><?= e($settings['company_address'] ?? 'Vitória — Espírito Santo') ?></span><br>
              <small class="text-muted-luxor"><?= e($settings['company_hours'] ?? '') ?></small>
            </li>
          </ul>
          <button type="button" class="btn btn-luxor-whatsapp w-100" onclick="toggleLuxorWhatsApp()">
            <i class="bi bi-whatsapp me-2"></i>Iniciar Conversa no WhatsApp
          </button>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="luxor-panel p-4 p-lg-5">
          <h2 class="h3 mb-1">Envie sua Mensagem</h2>
          <p class="small text-muted-luxor mb-4">Seu contato é registrado imediatamente em nosso CRM para retorno prioritário.</p>

          <form action="<?= url('/contato') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="text" name="website_hp" value="" class="d-none" tabindex="-1" autocomplete="off">

            <div class="row g-3">
              <div class="col-md-6">
                <label for="c_name" class="form-label small text-sand">Nome completo *</label>
                <input type="text" id="c_name" name="name" value="<?= e(old('name')) ?>" class="form-control luxor-form-control" required>
              </div>
              <div class="col-md-6">
                <label for="c_phone" class="form-label small text-sand">Telefone / WhatsApp *</label>
                <input type="tel" id="c_phone" name="phone" value="<?= e(old('phone')) ?>" class="form-control luxor-form-control" required>
              </div>
              <div class="col-md-6">
                <label for="c_email" class="form-label small text-sand">E-mail</label>
                <input type="email" id="c_email" name="email" value="<?= e(old('email')) ?>" class="form-control luxor-form-control">
              </div>
              <div class="col-md-6">
                <label for="c_interest" class="form-label small text-sand">Assunto / Interesse</label>
                <select id="c_interest" name="interest_type" class="form-select luxor-form-select">
                  <option value="compra">Comprar imóvel</option>
                  <option value="vender_imovel">Vender meu imóvel</option>
                  <option value="avaliacao">Avaliação de imóvel</option>
                  <option value="locacao">Locação</option>
                  <option value="informacoes">Informações gerais</option>
                </select>
              </div>
              <div class="col-12">
                <label for="c_msg" class="form-label small text-sand">Mensagem *</label>
                <textarea id="c_msg" name="message" rows="4" class="form-control luxor-form-control" required placeholder="Como podemos ajudar você?"><?= e(old('message')) ?></textarea>
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="lgpd_consent" id="contactLgpd" value="1" required>
                  <label class="form-check-label small text-muted-luxor" for="contactLgpd">
                    Concordo com o tratamento dos meus dados pessoais conforme a <a href="<?= url('/politica-de-privacidade') ?>">Política de Privacidade</a> (LGPD).
                  </label>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-luxor-gold w-100 py-3">Enviar Mensagem</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
