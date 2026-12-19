<?php
/** @var array $users */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <p class="small text-secondary mb-0">Controle de perfis (Administrador, Gerente e Corretor) e permissões de acesso.</p>
  <a href="<?= url('/admin/usuarios/novo') ?>" class="btn btn-gold btn-sm"><i class="bi bi-person-plus me-1"></i>Novo Usuário / Corretor</a>
</div>

<div class="admin-card">
  <div class="table-responsive">
    <table class="table admin-table align-middle mb-0">
      <thead>
        <tr>
          <th>Nome / E-mail</th>
          <th>Perfil</th>
          <th>CRECI / Corretor</th>
          <th>Status</th>
          <th>Último Login</th>
          <th class="text-end">Ação</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td>
              <strong><?= e($u['name']) ?></strong>
              <div class="small text-secondary"><?= e($u['email']) ?></div>
            </td>
            <td><span class="badge bg-dark border border-warning text-warning"><?= e($u['role_name']) ?></span></td>
            <td class="small"><?= e($u['creci'] ?: '—') ?></td>
            <td>
              <?php if (!empty($u['is_active'])): ?>
                <span class="badge bg-success">Ativo</span>
              <?php else: ?>
                <span class="badge bg-secondary">Inativo</span>
              <?php endif; ?>
            </td>
            <td class="small text-secondary"><?= e(format_date_br($u['last_login_at'], true)) ?></td>
            <td class="text-end">
              <a href="<?= url('/admin/usuarios/' . $u['id'] . '/editar') ?>" class="btn btn-outline-info btn-sm">Editar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
