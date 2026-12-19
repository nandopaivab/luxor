<?php
/** @var array|null $page */
$isEdit = $page !== null;
$action = $isEdit ? url('/admin/paginas/' . $page['id'] . '/atualizar') : url('/admin/paginas');
$val = static fn(string $k, mixed $d = '') => $isEdit ? ($page[$k] ?? $d) : old($k, (string) $d);
?>

<div class="mb-3">
  <a href="<?= url('/admin/paginas') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<form method="POST" action="<?= $action ?>">
  <?= csrf_field() ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="admin-card mb-4">
        <h2 class="h6 text-warning text-uppercase mb-3">Conteúdo da Página</h2>
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label small">Título Principal (H1) *</label>
            <input type="text" name="title" value="<?= e($val('title')) ?>" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small">URL Amigável (Slug)</label>
            <input type="text" name="slug" value="<?= e($val('slug')) ?>" class="form-control" <?= !empty($page['is_system']) ? 'readonly' : '' ?>>
          </div>
          <div class="col-12">
            <label class="form-label small">Subtítulo</label>
            <input type="text" name="subtitle" value="<?= e($val('subtitle')) ?>" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label small">Conteúdo Editorial (HTML semântico H2/H3/P/UL)</label>
            <textarea name="content_html" rows="12" class="form-control font-monospace small"><?= e($val('content_html')) ?></textarea>
          </div>
        </div>
      </div>

      <div class="admin-card">
        <h2 class="h6 text-warning text-uppercase mb-3">Metadados de SEO</h2>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label small">Meta Title</label>
            <input type="text" name="meta_title" value="<?= e($val('meta_title')) ?>" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label small">Meta Description</label>
            <textarea name="meta_description" rows="2" class="form-control"><?= e($val('meta_description')) ?></textarea>
          </div>
          <div class="col-md-8">
            <label class="form-label small">Canonical URL (opcional)</label>
            <input type="url" name="canonical_url" value="<?= e($val('canonical_url')) ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label small">Robots</label>
            <select name="robots" class="form-select">
              <option value="index, follow" <?= $val('robots', 'index, follow') === 'index, follow' ? 'selected' : '' ?>>index, follow</option>
              <option value="noindex, follow" <?= $val('robots') === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="admin-card">
        <h2 class="h6 text-warning text-uppercase mb-3">Filtros Locais & Publicação</h2>
        <?php if (!$isEdit): ?>
        <div class="mb-3">
          <label class="form-label small">Tipo de Página</label>
          <select name="page_type" class="form-select">
            <option value="local_seo">Página Local de SEO</option>
            <option value="institutional">Institucional</option>
            <option value="legal">Legal</option>
          </select>
        </div>
        <?php endif; ?>
        <div class="mb-3">
          <label class="form-label small">Filtrar imóveis por Cidade (para páginas locais)</label>
          <input type="text" name="city_filter" value="<?= e($val('city_filter')) ?>" class="form-control" placeholder="Ex.: Vitória">
        </div>
        <div class="mb-3">
          <label class="form-label small">Filtrar imóveis por Bairro</label>
          <input type="text" name="neighborhood_filter" value="<?= e($val('neighborhood_filter')) ?>" class="form-control" placeholder="Ex.: Praia do Canto">
        </div>
        <div class="mb-3">
          <label class="form-label small">Finalidade</label>
          <select name="purpose_filter" class="form-select">
            <option value="">Todas</option>
            <option value="venda" <?= $val('purpose_filter') === 'venda' ? 'selected' : '' ?>>Venda</option>
            <option value="locacao" <?= $val('purpose_filter') === 'locacao' ? 'selected' : '' ?>>Locação</option>
          </select>
        </div>
        <div class="form-check form-switch mb-4">
          <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pgPub" <?= !empty($val('is_published', 1)) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="pgPub">Página publicada</label>
        </div>
        <button type="submit" class="btn btn-gold w-100">Salvar Página e SEO</button>
      </div>
    </div>
  </div>
</form>
