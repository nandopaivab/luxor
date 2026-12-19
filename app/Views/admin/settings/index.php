<?php
use App\Core\Auth;

/** @var array $groupedSettings */
/** @var array $backups */

$groupLabels = [
    'general' => 'Identidade Institucional',
    'contact' => 'Contato e WhatsApp',
    'social' => 'Redes Sociais',
    'modules' => 'Módulos do Portal',
    'crm' => 'Configurações do CRM',
    'seo' => 'SEO Padrão',
    'integrations' => 'Integrações (Google Search Console, GA4, GTM e Meta Pixel)',
];
?>

<form method="POST" action="<?= url('/admin/configuracoes') ?>">
  <?= csrf_field() ?>

  <?php foreach ($groupedSettings as $group => $items): ?>
  <div class="admin-card mb-4">
    <h2 class="h6 text-warning text-uppercase mb-3"><?= e($groupLabels[$group] ?? ucfirst($group)) ?></h2>
    <div class="row g-3">
      <?php foreach ($items as $item): ?>
        <div class="<?= $item['field_type'] === 'textarea' ? 'col-12' : 'col-md-6' ?>">
          <label class="form-label small"><?= e($item['label']) ?></label>
          <?php if ($item['field_type'] === 'textarea'): ?>
            <textarea name="settings[<?= e($item['setting_key']) ?>]" rows="2" class="form-control form-control-sm"><?= e($item['setting_value']) ?></textarea>
          <?php elseif ($item['field_type'] === 'boolean'): ?>
            <select name="settings[<?= e($item['setting_key']) ?>]" class="form-select form-select-sm">
              <option value="1" <?= $item['setting_value'] === '1' ? 'selected' : '' ?>>Habilitado (Sim)</option>
              <option value="0" <?= $item['setting_value'] !== '1' ? 'selected' : '' ?>>Desabilitado (Não)</option>
            </select>
          <?php else: ?>
            <input type="<?= $item['field_type'] === 'number' ? 'number' : 'text' ?>" name="settings[<?= e($item['setting_key']) ?>]" value="<?= e($item['setting_value']) ?>" class="form-control form-control-sm">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>

  <div class="mb-5">
    <button type="submit" class="btn btn-gold px-4 py-2">
      <i class="bi bi-check2-circle me-1"></i>Salvar Todas as Configurações
    </button>
  </div>
</form>

<!-- Backups do Banco de Dados -->
<?php if (Auth::can('backup.manage')): ?>
<div class="admin-card" id="backups">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h2 class="h6 text-warning text-uppercase mb-1">Backup do Banco de Dados (MySQL SQL)</h2>
      <p class="small text-secondary mb-0">Gere dumps SQL seguros diretamente pelo painel ou agende via cron no Plesk (`php scripts/backup_db.php`).</p>
    </div>
    <form method="POST" action="<?= url('/admin/configuracoes/backup') ?>">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-outline-warning btn-sm"><i class="bi bi-database-down me-1"></i>Gerar Backup Agora</button>
    </form>
  </div>

  <?php if (empty($backups)): ?>
    <p class="small text-secondary mb-0">Nenhum backup gerado ainda.</p>
  <?php else: ?>
    <table class="table table-sm admin-table mb-0">
      <thead><tr><th>Arquivo</th><th>Tamanho</th><th>Criado em</th><th class="text-end">Download</th></tr></thead>
      <tbody>
        <?php foreach ($backups as $b): ?>
          <tr>
            <td><code><?= e($b['filename']) ?></code></td>
            <td class="small"><?= number_format($b['size'] / 1024, 1, ',', '.') ?> KB</td>
            <td class="small text-secondary"><?= e(format_date_br($b['created_at'], true)) ?></td>
            <td class="text-end">
              <a href="<?= url('/admin/configuracoes/backup/' . urlencode($b['filename'])) ?>" class="btn btn-outline-light btn-sm py-0">Baixar .sql</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
<?php endif; ?>
