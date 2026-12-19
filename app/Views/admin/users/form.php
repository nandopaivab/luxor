<?php
/** @var array|null $user */
/** @var array $roles */

$isEdit = $user !== null;
$action = $isEdit ? url('/admin/usuarios/' . $user['id'] . '/atualizar') : url('/admin/usuarios');
$val = static fn(string $k, mixed $d = '') => $isEdit ? ($user[$k] ?? $d) : old($k, (string) $d);
?>

<div class="mb-3">
  <a href="<?= url('/admin/usuarios') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<div class="admin-card">
  <form method="POST" action="<?= $action ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label small">Nome completo *</label>
        <input type="text" name="name" value="<?= e($val('name')) ?>" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label small">E-mail de acesso *</label>
        <input type="email" name="email" value="<?= e($val('email')) ?>" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label small">Perfil de Acesso *</label>
        <select name="role_id" class="form-select" required>
          <?php foreach ($roles as $r): ?>
            <option value="<?= (int) $r['id'] ?>" <?= (int) $val('role_id') === (int) $r['id'] ? 'selected' : '' ?>><?= e($r['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label small">Telefone</label>
        <input type="tel" name="phone" value="<?= e($val('phone')) ?>" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label small">Senha <?= $isEdit ? '(deixe em branco para manter)' : '(mín. 8 caracteres) *' ?></label>
        <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required minlength="8"' ?>>
      </div>

      <div class="col-12 pt-3 border-top border-secondary border-opacity-25">
        <h2 class="h6 text-warning text-uppercase">Dados e Foto do Corretor</h2>
      </div>
      <div class="col-md-6">
        <label class="form-label small">Foto do Corretor (JPG, PNG ou WebP)</label>
        <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
        <div class="form-text text-secondary">Recomendado: retrato quadrado ou vertical bem iluminado.</div>
      </div>
      <div class="col-md-6 d-flex align-items-center gap-3">
        <?php $currentPhoto = $val('photo') ?: $val('avatar'); ?>
        <?php if (!empty($currentPhoto)): ?>
          <img src="<?= asset($currentPhoto) ?>" alt="Foto atual" class="rounded border border-warning" style="width:72px;height:72px;object-fit:cover;object-position:top;">
          <small class="text-secondary">Foto atual exibida no site e nos imóveis.</small>
        <?php else: ?>
          <small class="text-secondary">Nenhuma foto enviada ainda.</small>
        <?php endif; ?>
      </div>
      <div class="col-md-4">
        <label class="form-label small">Número CRECI</label>
        <input type="text" name="creci" value="<?= e($val('creci')) ?>" class="form-control" placeholder="CRECI/ES 11880-F">
      </div>
      <div class="col-md-4">
        <label class="form-label small">WhatsApp (somente dígitos com 55)</label>
        <input type="text" name="whatsapp" value="<?= e($val('whatsapp')) ?>" class="form-control" placeholder="5527996968825">
      </div>
      <div class="col-md-4">
        <label class="form-label small">Especialidade</label>
        <input type="text" name="specialty" value="<?= e($val('specialty')) ?>" class="form-control">
      </div>
      <div class="col-12">
        <label class="form-label small">Biografia / Apresentação</label>
        <textarea name="bio" rows="3" class="form-control"><?= e($val('bio')) ?></textarea>
      </div>
      <div class="col-12 d-flex gap-4">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="uActive" <?= !empty($val('is_active', 1)) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="uActive">Usuário ativo</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="uFeat" <?= !empty($val('is_featured')) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="uFeat">Exibir corretor em destaque no site</label>
        </div>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-gold"><?= $isEdit ? 'Salvar Alterações' : 'Criar Usuário' ?></button>
      </div>
    </div>
  </form>
</div>
