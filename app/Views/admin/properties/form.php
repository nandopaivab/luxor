<?php
use App\Core\Auth;

/** @var array|null $property */
/** @var array $cities */
/** @var array $neighborhoods */
/** @var array $propertyTypes */
/** @var array $features */
/** @var array $brokers */

$isEdit = $property !== null;
$action = $isEdit ? url('/admin/imoveis/' . $property['id'] . '/atualizar') : url('/admin/imoveis');
$val = static fn(string $key, mixed $default = '') => $isEdit ? ($property[$key] ?? $default) : old($key, (string) $default);
$selectedFeatures = $isEdit ? ($property['feature_ids'] ?? []) : [];
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="<?= url('/admin/imoveis') ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Voltar à lista
  </a>
  <?php if ($isEdit && !empty($property['is_published'])): ?>
  <a href="<?= url('/imoveis/' . $property['slug']) ?>" target="_blank" class="btn btn-outline-warning btn-sm">
    <i class="bi bi-box-arrow-up-right me-1"></i>Abrir Página Pública
  </a>
  <?php endif; ?>
</div>

<form action="<?= $action ?>" method="POST" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="row g-4">
    <!-- Dados Principais -->
    <div class="col-lg-8">
      <div class="admin-card mb-4">
        <h2 class="h6 text-warning text-uppercase mb-3">1. Informações Gerais do Imóvel</h2>
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label small">Código Interno *</label>
            <input type="text" name="internal_code" value="<?= e($val('internal_code', 'LUX-' . random_int(100, 999))) ?>" class="form-control" required>
          </div>
          <div class="col-md-9">
            <label class="form-label small">Título do Imóvel *</label>
            <input type="text" name="title" value="<?= e($val('title')) ?>" class="form-control" required placeholder="Ex.: Apartamento Alto Padrão Frente-Mar na Praia do Canto">
          </div>
          <div class="col-md-6">
            <label class="form-label small">Subtítulo / Chamada Curta</label>
            <input type="text" name="subtitle" value="<?= e($val('subtitle')) ?>" class="form-control" placeholder="Ex.: 4 suítes, 285 m², vista definitiva">
          </div>
          <div class="col-md-6">
            <label class="form-label small">URL Amigável (Slug — opcional, gerado automaticamente)</label>
            <input type="text" name="slug" value="<?= e($val('slug')) ?>" class="form-control" placeholder="apartamento-alto-padrao-praia-do-canto">
          </div>

          <div class="col-md-4">
            <label class="form-label small">Tipo de Imóvel *</label>
            <select name="property_type_id" class="form-select" required>
              <option value="">Selecione...</option>
              <?php foreach ($propertyTypes as $t): ?>
                <option value="<?= (int) $t['id'] ?>" <?= (int) $val('property_type_id') === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small">Finalidade *</label>
            <select name="purpose" class="form-select" required>
              <option value="venda" <?= $val('purpose', 'venda') === 'venda' ? 'selected' : '' ?>>Venda</option>
              <option value="locacao" <?= $val('purpose') === 'locacao' ? 'selected' : '' ?>>Locação</option>
              <option value="venda_locacao" <?= $val('purpose') === 'venda_locacao' ? 'selected' : '' ?>>Venda e Locação</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small">Status Comercial</label>
            <select name="status" class="form-select">
              <option value="disponivel" <?= $val('status', 'disponivel') === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
              <option value="reservado" <?= $val('status') === 'reservado' ? 'selected' : '' ?>>Reservado</option>
              <option value="vendido" <?= $val('status') === 'vendido' ? 'selected' : '' ?>>Vendido</option>
              <option value="alugado" <?= $val('status') === 'alugado' ? 'selected' : '' ?>>Alugado</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label small">Descrição Completa (aceita HTML básico de parágrafos/listas) *</label>
            <textarea name="description" rows="6" class="form-control" required><?= e($val('description')) ?></textarea>
          </div>
          <div class="col-12">
            <label class="form-label small">Destaques em Tópicos (um por linha)</label>
            <textarea name="highlights" rows="3" class="form-control" placeholder="Vista permanente para o mar&#10;Elevador privativo&#10;4 vagas cobertas"><?= e($val('highlights')) ?></textarea>
          </div>
        </div>
      </div>

      <!-- Valores e Medidas -->
      <div class="admin-card mb-4">
        <h2 class="h6 text-warning text-uppercase mb-3">2. Valores, Medidas e Dormitórios</h2>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label small">Valor de Venda (R$)</label>
            <input type="text" name="price" value="<?= e($val('price')) ?>" class="form-control" placeholder="1500000.00">
          </div>
          <div class="col-md-4">
            <label class="form-label small">Valor de Locação Mensal (R$)</label>
            <input type="text" name="rent_price" value="<?= e($val('rent_price')) ?>" class="form-control" placeholder="Opcional">
          </div>
          <div class="col-md-4">
            <label class="form-label small">Valor Anterior (opcional)</label>
            <input type="text" name="previous_price" value="<?= e($val('previous_price')) ?>" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label small">Condomínio (R$)</label>
            <input type="text" name="condo_fee" value="<?= e($val('condo_fee')) ?>" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label small">IPTU Anual (R$)</label>
            <input type="text" name="iptu_annual" value="<?= e($val('iptu_annual')) ?>" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label small">Área Construída (m²)</label>
            <input type="text" name="built_area" value="<?= e($val('built_area')) ?>" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label small">Área do Terreno (m²)</label>
            <input type="text" name="land_area" value="<?= e($val('land_area')) ?>" class="form-control">
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small">Quartos</label>
            <input type="number" min="0" name="bedrooms" value="<?= e($val('bedrooms', 0)) ?>" class="form-control">
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small">Suítes</label>
            <input type="number" min="0" name="suites" value="<?= e($val('suites', 0)) ?>" class="form-control">
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small">Banheiros</label>
            <input type="number" min="0" name="bathrooms" value="<?= e($val('bathrooms', 0)) ?>" class="form-control">
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small">Vagas</label>
            <input type="number" min="0" name="parking_spaces" value="<?= e($val('parking_spaces', 0)) ?>" class="form-control">
          </div>
        </div>
      </div>

      <!-- Localização -->
      <div class="admin-card mb-4">
        <h2 class="h6 text-warning text-uppercase mb-3">3. Endereço e Localização</h2>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label small">Cidade *</label>
            <select name="city_id" class="form-select" required>
              <option value="">Selecione...</option>
              <?php foreach ($cities as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (int) $val('city_id') === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?>/<?= e($c['uf']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label small">Bairro</label>
            <select name="neighborhood_id" class="form-select">
              <option value="">Selecione...</option>
              <?php foreach ($neighborhoods as $n): ?>
                <option value="<?= (int) $n['id'] ?>" <?= (int) $val('neighborhood_id') === (int) $n['id'] ? 'selected' : '' ?>><?= e($n['name']) ?> (<?= e($n['city_name']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label small">Endereço</label>
            <input type="text" name="address" value="<?= e($val('address')) ?>" class="form-control">
          </div>
          <div class="col-md-2">
            <label class="form-label small">Número</label>
            <input type="text" name="address_number" value="<?= e($val('address_number')) ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label small">CEP</label>
            <input type="text" name="zipcode" value="<?= e($val('zipcode')) ?>" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label small">Latitude (opcional)</label>
            <input type="text" name="latitude" value="<?= e($val('latitude')) ?>" class="form-control" placeholder="-20.2976000">
          </div>
          <div class="col-md-6">
            <label class="form-label small">Longitude (opcional)</label>
            <input type="text" name="longitude" value="<?= e($val('longitude')) ?>" class="form-control" placeholder="-40.2925000">
          </div>
        </div>
      </div>

      <!-- Características -->
      <div class="admin-card mb-4">
        <h2 class="h6 text-warning text-uppercase mb-3">4. Características e Diferenciais</h2>
        <div class="row g-2">
          <?php foreach ($features as $feat): ?>
            <div class="col-sm-6 col-md-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="features[]" value="<?= (int) $feat['id'] ?>" id="pf_<?= (int) $feat['id'] ?>" <?= in_array((int) $feat['id'], $selectedFeatures, true) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="pf_<?= (int) $feat['id'] ?>"><?= e($feat['name']) ?></label>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Mídia & Upload -->
      <div class="admin-card mb-4" id="galeria">
        <h2 class="h6 text-warning text-uppercase mb-3">5. Galeria de Fotografias, Vídeo e Tour Virtual</h2>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label small">Link do Vídeo (Embed YouTube / Vimeo)</label>
            <input type="url" name="video_url" value="<?= e($val('video_url')) ?>" class="form-control" placeholder="https://www.youtube.com/embed/...">
          </div>
          <div class="col-md-6">
            <label class="form-label small">Link do Tour Virtual 360°</label>
            <input type="url" name="virtual_tour_url" value="<?= e($val('virtual_tour_url')) ?>" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label small">Enviar novas fotografias (JPG, PNG ou WebP — conversão automática WebP ativa)</label>
            <input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
          </div>
        </div>

        <?php if ($isEdit && !empty($property['images'])): ?>
          <div class="row g-3 mt-2">
            <?php foreach ($property['images'] as $img): ?>
              <div class="col-6 col-md-4 col-xl-3">
                <div class="p-2 rounded border <?= !empty($img['is_primary']) ? 'border-warning' : 'border-secondary' ?>">
                  <img src="<?= asset($img['webp_path'] ?: $img['file_path']) ?>" alt="" class="img-fluid rounded mb-2" style="aspect-ratio:4/3;object-fit:cover;width:100%;">
                  <div class="d-flex justify-content-between align-items-center gap-1">
                    <?php if (!empty($img['is_primary'])): ?>
                      <span class="badge bg-warning text-dark">Principal</span>
                    <?php else: ?>
                      <button type="submit" formaction="<?= url('/admin/imoveis/' . $property['id'] . '/fotos/' . $img['id'] . '/principal') ?>" class="btn btn-outline-warning btn-sm py-0 px-2" style="font-size:.72rem;">Principal</button>
                    <?php endif; ?>
                    <button type="submit" formaction="<?= url('/admin/imoveis/' . $property['id'] . '/fotos/' . $img['id'] . '/excluir') ?>" class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size:.72rem;" onclick="return confirm('Excluir esta foto?');">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- SEO do Imóvel -->
      <div class="admin-card mb-4">
        <h2 class="h6 text-warning text-uppercase mb-3">6. Metadados de SEO (Google & Redes Sociais)</h2>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label small">Meta Title (até 65 caracteres recomendados)</label>
            <input type="text" name="meta_title" value="<?= e($val('meta_title')) ?>" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label small">Meta Description (até 160 caracteres recomendados)</label>
            <textarea name="meta_description" rows="2" class="form-control"><?= e($val('meta_description')) ?></textarea>
          </div>
          <div class="col-md-8">
            <label class="form-label small">Canonical URL (opcional — padrão automático)</label>
            <input type="url" name="canonical_url" value="<?= e($val('canonical_url')) ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label small">Diretiva Robots</label>
            <select name="robots" class="form-select">
              <option value="index, follow" <?= $val('robots', 'index, follow') === 'index, follow' ? 'selected' : '' ?>>index, follow</option>
              <option value="noindex, follow" <?= $val('robots') === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Barra Lateral de Publicação -->
    <div class="col-lg-4">
      <div class="admin-card mb-4 sticky-lg-top" style="top:16px;">
        <h2 class="h6 text-warning text-uppercase mb-3">Publicação & Responsável</h2>

        <div class="mb-3">
          <label class="form-label small">Corretor Responsável</label>
          <select name="broker_id" class="form-select">
            <option value="">Selecione...</option>
            <?php foreach ($brokers as $b): ?>
              <option value="<?= (int) $b['id'] ?>" <?= (int) $val('broker_id') === (int) $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?> (<?= e($b['creci']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label small">Selo / Tarja (ex.: EXCLUSIVO, OPORTUNIDADE)</label>
          <input type="text" name="badge_label" value="<?= e($val('badge_label')) ?>" class="form-control" placeholder="EXCLUSIVO">
        </div>

        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" name="price_on_request" value="1" id="swPriceReq" <?= !empty($val('price_on_request')) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="swPriceReq">Exibir valor como "Sob consulta"</label>
        </div>

        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="swFeatured" <?= !empty($val('is_featured')) ? 'checked' : '' ?>>
          <label class="form-check-label small" for="swFeatured">Destacar na Página Inicial</label>
        </div>

        <?php if (Auth::can('properties.publish')): ?>
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" name="is_published" value="1" id="swPub" <?= !empty($val('is_published', $isEdit ? 0 : 1)) ? 'checked' : '' ?>>
          <label class="form-check-label small text-success fw-semibold" for="swPub">Publicado no site público</label>
        </div>
        <?php endif; ?>

        <div class="form-check form-switch mb-4">
          <input class="form-check-input" type="checkbox" name="is_demo" value="1" id="swDemo" <?= !empty($val('is_demo')) ? 'checked' : '' ?>>
          <label class="form-check-label small text-secondary" for="swDemo">Marcar como registro demonstrativo</label>
        </div>

        <button type="submit" class="btn btn-gold w-100 py-2">
          <i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Imóvel' ?>
        </button>
      </div>
    </div>
  </div>
</form>

<!-- Cadastro rápido de Cidade / Bairro / Característica -->
<div class="admin-card mt-4">
  <h2 class="h6 text-warning text-uppercase mb-3">Cadastro Rápido de Apoio (Cidade, Bairro ou Característica)</h2>
  <div class="row g-3">
    <div class="col-md-4">
      <form method="POST" action="<?= url('/admin/catalogo') ?>" class="d-flex gap-2">
        <?= csrf_field() ?>
        <input type="hidden" name="kind" value="city">
        <input type="text" name="name" class="form-control form-control-sm" placeholder="Nova cidade" required>
        <input type="text" name="uf" class="form-control form-control-sm" style="max-width:58px;" value="ES" maxlength="2" required>
        <button type="submit" class="btn btn-outline-warning btn-sm">+</button>
      </form>
    </div>
    <div class="col-md-4">
      <form method="POST" action="<?= url('/admin/catalogo') ?>" class="d-flex gap-2">
        <?= csrf_field() ?>
        <input type="hidden" name="kind" value="neighborhood">
        <select name="city_id" class="form-select form-select-sm" required>
          <?php foreach ($cities as $c): ?>
            <option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="text" name="name" class="form-control form-control-sm" placeholder="Novo bairro" required>
        <button type="submit" class="btn btn-outline-warning btn-sm">+</button>
      </form>
    </div>
    <div class="col-md-4">
      <form method="POST" action="<?= url('/admin/catalogo') ?>" class="d-flex gap-2">
        <?= csrf_field() ?>
        <input type="hidden" name="kind" value="feature">
        <input type="text" name="name" class="form-control form-control-sm" placeholder="Nova característica" required>
        <button type="submit" class="btn btn-outline-warning btn-sm">+</button>
      </form>
    </div>
  </div>
</div>
