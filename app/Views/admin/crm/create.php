<?php
use App\Core\Auth;

/** @var array $statuses */
/** @var array $brokers */
/** @var array $properties */
?>

<div class="mb-3">
  <a href="<?= url('/admin/crm') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Voltar ao CRM</a>
</div>

<div class="admin-card">
  <h2 class="h6 text-warning text-uppercase mb-3">Cadastro Manual de Lead</h2>
  <form method="POST" action="<?= url('/admin/crm/leads') ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label small">Nome do Cliente / Proprietário *</label>
        <input type="text" name="name" value="<?= e(old('name')) ?>" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label small">Telefone</label>
        <input type="tel" name="phone" value="<?= e(old('phone')) ?>" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small">WhatsApp</label>
        <input type="tel" name="whatsapp" value="<?= e(old('whatsapp')) ?>" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label small">E-mail</label>
        <input type="email" name="email" value="<?= e(old('email')) ?>" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label small">Tipo de Interesse</label>
        <select name="interest_type" class="form-select">
          <option value="compra">Compra de Imóvel</option>
          <option value="vender_imovel">Vender Meu Imóvel</option>
          <option value="avaliacao">Avaliação Patrimonial</option>
          <option value="locacao">Locação</option>
          <option value="informacoes">Informações Gerais</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label small">Origem do Contato</label>
        <select name="source" class="form-select">
          <option value="cadastro_manual">Cadastro Manual</option>
          <option value="whatsapp">WhatsApp</option>
          <option value="instagram">Instagram</option>
          <option value="google_ads">Google Ads</option>
          <option value="indicacao">Indicação</option>
          <option value="captacao_proprietario">Captação Proprietário</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label small">Imóvel Relacionado</label>
        <select name="property_id" class="form-select">
          <option value="">Nenhum</option>
          <?php foreach ($properties as $p): ?>
            <option value="<?= (int) $p['id'] ?>">[<?= e($p['internal_code']) ?>] <?= e($p['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label small">Cidade de Interesse</label>
        <input type="text" name="city_interest" class="form-control" placeholder="Vitória">
      </div>
      <div class="col-md-4">
        <label class="form-label small">Bairro de Interesse</label>
        <input type="text" name="neighborhood_interest" class="form-control" placeholder="Praia do Canto">
      </div>
      <div class="col-md-3">
        <label class="form-label small">Valor Estimado (R$)</label>
        <input type="text" name="estimated_value" class="form-control" placeholder="2500000">
      </div>
      <div class="col-md-3">
        <label class="form-label small">Campanha</label>
        <input type="text" name="campaign" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small">Etapa Inicial</label>
        <select name="status_id" class="form-select">
          <?php foreach ($statuses as $st): ?>
            <option value="<?= (int) $st['id'] ?>"><?= e($st['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php if (Auth::can('crm.assign')): ?>
      <div class="col-md-3">
        <label class="form-label small">Corretor Responsável</label>
        <select name="broker_id" class="form-select">
          <option value="">Não atribuído</option>
          <?php foreach ($brokers as $b): ?>
            <option value="<?= (int) $b['id'] ?>"><?= e($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <div class="col-12">
        <label class="form-label small">Observações Iniciais</label>
        <textarea name="notes" rows="3" class="form-control"></textarea>
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="lgpd_consent" value="1" id="manualLgpd" checked>
          <label class="form-check-label small text-secondary" for="manualLgpd">Cliente ciente do contato comercial (LGPD)</label>
        </div>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-gold">Cadastrar Lead no CRM</button>
      </div>
    </div>
  </form>
</div>
