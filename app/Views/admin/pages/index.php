<?php
use App\Core\Auth;

/** @var array $pages */
/** @var array $redirects */
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <p class="small text-secondary mb-0">Edite conteúdos, títulos, meta descriptions e páginas locais de SEO indexáveis no Google.</p>
  <a href="<?= url('/admin/paginas/nova') ?>" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg me-1"></i>Nova Página Local SEO</a>
</div>

<div class="admin-card mb-4">
  <div class="table-responsive">
    <table class="table admin-table align-middle mb-0">
      <thead>
        <tr>
          <th>Página / URL</th>
          <th>Tipo</th>
          <th>Meta Title</th>
          <th>Status</th>
          <th class="text-end">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pages as $p): ?>
          <tr>
            <td>
              <strong><?= e($p['title']) ?></strong>
              <div class="small text-secondary">/<?= e($p['slug']) ?></div>
            </td>
            <td><span class="badge bg-dark border border-secondary text-warning"><?= e($p['page_type']) ?></span></td>
            <td class="small text-secondary"><?= e(mb_substr((string) ($p['meta_title'] ?: 'Automático'), 0, 58)) ?></td>
            <td><?= !empty($p['is_published']) ? '<span class="badge bg-success">Publicada</span>' : '<span class="badge bg-secondary">Rascunho</span>' ?></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= url('/' . $p['slug']) ?>" target="_blank" class="btn btn-outline-light btn-sm" title="Abrir"><i class="bi bi-eye"></i></a>
                <a href="<?= url('/admin/paginas/' . $p['id'] . '/editar') ?>" class="btn btn-outline-info btn-sm">Editar & SEO</a>
                <?php if (empty($p['is_system'])): ?>
                <form method="POST" action="<?= url('/admin/paginas/' . $p['id'] . '/excluir') ?>" onsubmit="return confirm('Excluir esta página?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Redirecionamentos 301 -->
<?php if (Auth::can('seo.manage')): ?>
<div class="admin-card" id="redirecionamentos">
  <h2 class="h6 text-warning text-uppercase mb-3">Redirecionamentos 301 / 302 (SEO Técnico)</h2>
  <form method="POST" action="<?= url('/admin/seo/redirecionamentos') ?>" class="row g-2 mb-4">
    <?= csrf_field() ?>
    <div class="col-md-4">
      <input type="text" name="source_path" class="form-control form-control-sm" placeholder="Origem (ex.: /imovel-antigo)" required>
    </div>
    <div class="col-md-5">
      <input type="text" name="target_path" class="form-control form-control-sm" placeholder="Destino (ex.: /imoveis/novo-slug ou https://...)" required>
    </div>
    <div class="col-md-1">
      <select name="status_code" class="form-select form-select-sm">
        <option value="301">301</option>
        <option value="302">302</option>
      </select>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-gold btn-sm w-100">Adicionar</button>
    </div>
  </form>

  <?php if (empty($redirects)): ?>
    <p class="small text-secondary mb-0">Nenhum redirecionamento cadastrado. Arquivos dinâmicos ativos: <a href="/sitemap.xml" target="_blank">/sitemap.xml</a>, <a href="/robots.txt" target="_blank">/robots.txt</a> e <a href="/llms.txt" target="_blank">/llms.txt</a>.</p>
  <?php else: ?>
    <table class="table table-sm admin-table mb-0">
      <thead><tr><th>Origem</th><th>Destino</th><th>Código</th><th>Acessos</th><th class="text-end">Ação</th></tr></thead>
      <tbody>
        <?php foreach ($redirects as $r): ?>
          <tr>
            <td><code><?= e($r['source_path']) ?></code></td>
            <td><code><?= e($r['target_path']) ?></code></td>
            <td><?= (int) $r['status_code'] ?></td>
            <td><?= (int) $r['hits'] ?></td>
            <td class="text-end">
              <form method="POST" action="<?= url('/admin/seo/redirecionamentos/' . $r['id'] . '/excluir') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-danger btn-sm py-0"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
<?php endif; ?>
