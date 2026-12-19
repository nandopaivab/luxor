<div class="admin-card" style="max-width:480px;">
  <h2 class="h6 text-warning text-uppercase mb-3">Atualizar Minha Senha</h2>
  <form method="POST" action="<?= url('/admin/minha-senha') ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label small">Nova senha (mínimo 8 caracteres)</label>
      <input type="password" name="new_password" class="form-control" required minlength="8">
    </div>
    <div class="mb-3">
      <label class="form-label small">Confirmar nova senha</label>
      <input type="password" name="confirm_password" class="form-control" required minlength="8">
    </div>
    <button type="submit" class="btn btn-gold">Atualizar Senha</button>
  </form>
</div>
