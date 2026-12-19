<?php
/** @var array $logs */
?>
<div class="admin-card">
  <h2 class="h6 text-warning text-uppercase mb-3">Registro de Atividades Administrativas (Auditoria)</h2>
  <div class="table-responsive">
    <table class="table table-sm admin-table align-middle mb-0">
      <thead>
        <tr>
          <th>Data/Hora</th>
          <th>Usuário</th>
          <th>Ação</th>
          <th>Descrição</th>
          <th>IP</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td class="small text-secondary text-nowrap"><?= e(format_date_br($log['created_at'], true)) ?></td>
            <td class="small"><?= e($log['user_name'] ?: 'Sistema') ?></td>
            <td><span class="badge bg-dark border border-secondary text-warning"><?= e($log['action']) ?></span></td>
            <td class="small"><?= e($log['description']) ?></td>
            <td class="small text-secondary"><?= e($log['ip_address']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
