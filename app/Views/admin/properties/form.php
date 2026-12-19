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
            <input type="text" name="latitude" id="prop_latitude" value="<?= e($val('latitude')) ?>" class="form-control" placeholder="-20.2976000">
          </div>
          <div class="col-md-6">
            <label class="form-label small">Longitude (opcional)</label>
            <input type="text" name="longitude" id="prop_longitude" value="<?= e($val('longitude')) ?>" class="form-control" placeholder="-40.2925000">
          </div>

          <!-- Seletor Interativo de Mapa (Clique, Arraste, Busca, GPS ou Link do Google Maps) -->
          <div class="col-12 mt-3">
            <div class="p-3 rounded border border-warning border-opacity-25 bg-black bg-opacity-25">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <label class="form-label small text-warning mb-0 fw-semibold">
                  <i class="bi bi-geo-alt-fill me-1"></i>Marcar Localização no Mapa (clique ou arraste o pino)
                </label>
                <div class="d-flex flex-wrap gap-1">
                  <button type="button" class="btn btn-outline-warning btn-sm py-0 px-2" id="btnGeocodeAddress" style="font-size:.75rem;">
                    <i class="bi bi-search me-1"></i>Buscar endereço
                  </button>
                  <button type="button" class="btn btn-outline-light btn-sm py-0 px-2" id="btnUseGps" style="font-size:.75rem;">
                    <i class="bi bi-crosshair me-1"></i>Usar GPS atual
                  </button>
                  <a href="#" target="_blank" rel="noopener" class="btn btn-outline-info btn-sm py-0 px-2" id="btnOpenGoogleMaps" style="font-size:.75rem;">
                    <i class="bi bi-map me-1"></i>Abrir no Google Maps
                  </a>
                </div>
              </div>

              <div class="input-group input-group-sm mb-2">
                <span class="input-group-text bg-dark text-secondary border-secondary"><i class="bi bi-link-45deg"></i></span>
                <input type="text" id="gmapsLinkInput" class="form-control" placeholder="Ou cole aqui um link do Google Maps (ex.: https://www.google.com/maps/@-20.29,-40.29,17z) ou coordenadas">
                <button type="button" class="btn btn-outline-warning" id="btnParseGmaps">Aplicar</button>
              </div>

              <div id="luxorMapPicker" style="height:340px;width:100%;border-radius:6px;overflow:hidden;border:1px solid rgba(200,164,93,0.3);background:#121218;"></div>
              <div class="d-flex justify-content-between align-items-center mt-2">
                <small class="text-secondary" id="mapStatusText">Clique em qualquer ponto do mapa ou arraste o marcador para definir a posição exata.</small>
                <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none" id="btnClearCoords" style="font-size:.74rem;">Limpar coordenadas</button>
              </div>
            </div>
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

<?php $gmapsKey = trim((string) ($googleMapsApiKey ?? '')); ?>
<?php if ($gmapsKey === ''): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const mapEl = document.getElementById('luxorMapPicker');
  const latInput = document.getElementById('prop_latitude');
  const lngInput = document.getElementById('prop_longitude');
  const statusEl = document.getElementById('mapStatusText');
  const openBtn = document.getElementById('btnOpenGoogleMaps');
  const geocodeBtn = document.getElementById('btnGeocodeAddress');
  const gpsBtn = document.getElementById('btnUseGps');
  const parseBtn = document.getElementById('btnParseGmaps');
  const clearBtn = document.getElementById('btnClearCoords');
  const linkInput = document.getElementById('gmapsLinkInput');
  if (!mapEl || !latInput || !lngInput) return;

  const defaultLat = -20.2976; // Vitória / ES
  const defaultLng = -40.2925;
  const initLat = parseFloat(latInput.value);
  const initLng = parseFloat(lngInput.value);
  const hasInit = !isNaN(initLat) && !isNaN(initLng);
  const startLat = hasInit ? initLat : defaultLat;
  const startLng = hasInit ? initLng : defaultLng;

  let setMarkerPos = function () {};

  function updateInputs(lat, lng, msg) {
    latInput.value = Number(lat).toFixed(7);
    lngInput.value = Number(lng).toFixed(7);
    updateOpenLink(lat, lng);
    if (statusEl && msg) statusEl.textContent = msg;
  }

  function updateOpenLink(lat, lng) {
    if (!openBtn) return;
    if (!isNaN(lat) && !isNaN(lng)) {
      openBtn.href = 'https://www.google.com/maps?q=' + encodeURIComponent(lat + ',' + lng);
      openBtn.classList.remove('disabled');
    } else {
      openBtn.href = 'https://www.google.com/maps/@-20.2976,-40.2925,13z';
    }
  }
  updateOpenLink(hasInit ? initLat : NaN, hasInit ? initLng : NaN);

  const gmapsKey = <?= json_encode($gmapsKey, JSON_UNESCAPED_UNICODE) ?>;

  if (gmapsKey) {
    // Modo Google Maps JavaScript API oficial (quando chave cadastrada nas Configurações)
    window.initLuxorGoogleMap = function () {
      const center = { lat: startLat, lng: startLng };
      const map = new google.maps.Map(mapEl, {
        center: center,
        zoom: hasInit ? 16 : 12,
        mapTypeId: 'roadmap',
        streetViewControl: true,
        mapTypeControl: true
      });
      const marker = new google.maps.Marker({
        position: center,
        map: hasInit ? map : null,
        draggable: true
      });

      setMarkerPos = function (lat, lng, zoom) {
        const pos = { lat: Number(lat), lng: Number(lng) };
        marker.setPosition(pos);
        marker.setMap(map);
        map.panTo(pos);
        if (zoom) map.setZoom(zoom);
      };

      map.addListener('click', function (ev) {
        const lat = ev.latLng.lat(), lng = ev.latLng.lng();
        setMarkerPos(lat, lng);
        updateInputs(lat, lng, 'Localização marcada no mapa.');
      });
      marker.addListener('dragend', function () {
        const pos = marker.getPosition();
        updateInputs(pos.lat(), pos.lng(), 'Marcador reposicionado.');
      });
    };
    const s = document.createElement('script');
    s.src = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(gmapsKey) + '&callback=initLuxorGoogleMap';
    s.async = true;
    document.head.appendChild(s);
  } else if (typeof L !== 'undefined') {
    // Modo Mapa Interativo Gratuito com camadas Google Ruas / Satélite Híbrido / OpenStreetMap
    const googleStreets = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
      maxZoom: 20, attribution: 'Google Maps'
    });
    const googleHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
      maxZoom: 20, attribution: 'Google Satélite'
    });
    const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19, attribution: '&copy; OpenStreetMap'
    });

    const map = L.map(mapEl, {
      center: [startLat, startLng],
      zoom: hasInit ? 16 : 12,
      layers: [googleStreets]
    });

    L.control.layers({
      'Mapa (Google)': googleStreets,
      'Satélite': googleHybrid,
      'OpenStreetMap': osmLayer
    }).addTo(map);

    let marker = null;

    setMarkerPos = function (lat, lng, zoom) {
      const pos = [Number(lat), Number(lng)];
      if (!marker) {
        marker = L.marker(pos, { draggable: true }).addTo(map);
        marker.on('dragend', function () {
          const p = marker.getLatLng();
          updateInputs(p.lat, p.lng, 'Marcador reposicionado.');
        });
      } else {
        marker.setLatLng(pos);
      }
      map.setView(pos, zoom || Math.max(map.getZoom(), 15));
    };

    if (hasInit) {
      setMarkerPos(initLat, initLng, 16);
    }

    map.on('click', function (e) {
      setMarkerPos(e.latlng.lat, e.latlng.lng);
      updateInputs(e.latlng.lat, e.latlng.lng, 'Localização marcada com sucesso.');
    });
  }

  // Sincroniza quando o usuário digita manualmente
  function syncFromInputs() {
    const la = parseFloat(latInput.value);
    const lo = parseFloat(lngInput.value);
    if (!isNaN(la) && !isNaN(lo)) {
      setMarkerPos(la, lo, 16);
      updateOpenLink(la, lo);
    }
  }
  latInput.addEventListener('change', syncFromInputs);
  lngInput.addEventListener('change', syncFromInputs);

  // Colar link do Google Maps ou coordenadas "lat, lng"
  if (parseBtn && linkInput) {
    parseBtn.addEventListener('click', function () {
      const txt = linkInput.value.trim();
      if (!txt) return;
      let match = txt.match(/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/)
        || txt.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/)
        || txt.match(/[?&](?:q|ll)=(-?\d+\.\d+),\s*(-?\d+\.\d+)/)
        || txt.match(/(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
      if (match) {
        const la = parseFloat(match[1]);
        const lo = parseFloat(match[2]);
        setMarkerPos(la, lo, 17);
        updateInputs(la, lo, 'Coordenadas extraídas do link do Google Maps!');
      } else if (statusEl) {
        statusEl.textContent = 'Não foi possível extrair coordenadas deste texto. Abra o ponto no Google Maps e copie a URL completa da barra de endereço.';
      }
    });
  }

  // Buscar endereço digitado no formulário
  if (geocodeBtn) {
    geocodeBtn.addEventListener('click', async function () {
      const addr = document.querySelector('input[name="address"]')?.value || '';
      const num = document.querySelector('input[name="address_number"]')?.value || '';
      const zip = document.querySelector('input[name="zipcode"]')?.value || '';
      const citySel = document.querySelector('select[name="city_id"]');
      const neighSel = document.querySelector('select[name="neighborhood_id"]');
      const cityTxt = citySel && citySel.selectedIndex > 0 ? citySel.options[citySel.selectedIndex].text : '';
      const neighTxt = neighSel && neighSel.selectedIndex > 0 ? neighSel.options[neighSel.selectedIndex].text.replace(/\s*\([^)]*\)/, '') : '';

      const query = [addr, num, neighTxt, cityTxt, zip, 'Brasil'].filter(Boolean).join(', ');
      if (!query || query === 'Brasil') {
        if (statusEl) statusEl.textContent = 'Preencha ao menos a cidade, bairro ou endereço para buscar no mapa.';
        return;
      }
      if (statusEl) statusEl.textContent = 'Buscando endereço no mapa...';
      try {
        const res = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(query));
        const data = await res.json();
        if (Array.isArray(data) && data.length > 0) {
          const la = parseFloat(data[0].lat);
          const lo = parseFloat(data[0].lon);
          setMarkerPos(la, lo, 16);
          updateInputs(la, lo, 'Endereço localizado! Ajuste o pino arrastando se necessário.');
        } else if (statusEl) {
          statusEl.textContent = 'Endereço exato não encontrado. Clique diretamente no mapa ou cole o link do Google Maps.';
        }
      } catch (e) {
        if (statusEl) statusEl.textContent = 'Não foi possível consultar o endereço agora. Marque manualmente no mapa.';
      }
    });
  }

  // Usar GPS do iPhone / Navegador
  if (gpsBtn) {
    gpsBtn.addEventListener('click', function () {
      if (!navigator.geolocation) {
        if (statusEl) statusEl.textContent = 'Geolocalização não suportada neste navegador.';
        return;
      }
      if (statusEl) statusEl.textContent = 'Obtendo sua localização GPS...';
      navigator.geolocation.getCurrentPosition(
        function (pos) {
          setMarkerPos(pos.coords.latitude, pos.coords.longitude, 17);
          updateInputs(pos.coords.latitude, pos.coords.longitude, 'Localização GPS atual marcada com sucesso!');
        },
        function () {
          if (statusEl) statusEl.textContent = 'Permissão de GPS negada ou indisponível.';
        },
        { enableHighAccuracy: true, timeout: 10000 }
      );
    });
  }

  // Limpar coordenadas
  if (clearBtn) {
    clearBtn.addEventListener('click', function () {
      latInput.value = '';
      lngInput.value = '';
      if (statusEl) statusEl.textContent = 'Coordenadas removidas.';
    });
  }
});
</script>
