<?php
use App\Core\Auth;

/** @var array $lead */
/** @var array $statuses */
/** @var array $brokers */
/** @var array $users */
/** @var array $properties */
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div class="d-flex gap-2">
    <a href="<?= url('/admin/crm') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-kanban me-1"></i>Kanban</a>
    <a href="<?= url('/admin/crm/lista') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-list-ul me-1"></i>Lista</a>
  </div>
  <div class="d-flex gap-2">
    <?php if (!empty($lead['whatsapp'])): ?>
      <a href="<?= e(whatsapp_url($lead['whatsapp'], 'Olá ' . $lead['name'] . ', aqui é da Luxor Negócios Imobiliários.')) ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm">
        <i class="bi bi-whatsapp me-1"></i>Chamar no WhatsApp
      </a>
    <?php endif; ?>
    <?php if (Auth::can('crm.delete')): ?>
      <form method="POST" action="<?= url('/admin/crm/leads/' . $lead['id'] . '/excluir') ?>" onsubmit="return confirm('Confirma excluir permanentemente este lead?');">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4">
  <!-- Dados Editáveis do Lead + UTM + Anexos -->
  <div class="col-lg-5">
    <div class="admin-card mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 text-warning text-uppercase mb-0">Ficha do Cliente</h2>
        <span class="badge" style="background:<?= e($lead['status_color']) ?>;color:#0a0a0d;"><?= e($lead['status_name']) ?></span>
      </div>

      <form method="POST" action="<?= url('/admin/crm/leads/' . $lead['id'] . '/atualizar') ?>">
        <?= csrf_field() ?>
        <div class="row g-2">
          <div class="col-12">
            <label class="form-label small mb-1">Nome</label>
            <input type="text" name="name" value="<?= e($lead['name']) ?>" class="form-control form-control-sm" required>
          </div>
          <div class="col-6">
            <label class="form-label small mb-1">Telefone</label>
            <input type="text" name="phone" value="<?= e($lead['phone']) ?>" class="form-control form-control-sm">
          </div>
          <div class="col-6">
            <label class="form-label small mb-1">WhatsApp</label>
            <input type="text" name="whatsapp" value="<?= e($lead['whatsapp']) ?>" class="form-control form-control-sm">
          </div>
          <div class="col-12">
            <label class="form-label small mb-1">E-mail</label>
            <input type="email" name="email" value="<?= e($lead['email']) ?>" class="form-control form-control-sm">
          </div>
          <div class="col-6">
            <label class="form-label small mb-1">Etapa Comercial</label>
            <select name="status_id" class="form-select form-select-sm">
              <?php foreach ($statuses as $st): ?>
                <option value="<?= (int) $st['id'] ?>" <?= (int) $lead['status_id'] === (int) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label small mb-1">Interesse</label>
            <select name="interest_type" class="form-select form-select-sm">
              <?php foreach (['compra', 'locacao', 'vender_imovel', 'avaliacao', 'informacoes'] as $it): ?>
                <option value="<?= $it ?>" <?= $lead['interest_type'] === $it ? 'selected' : '' ?>><?= e(lead_interest_label($it)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php if (Auth::can('crm.assign')): ?>
          <div class="col-12">
            <label class="form-label small mb-1">Corretor Responsável</label>
            <select name="broker_id" class="form-select form-select-sm">
              <option value="">Não atribuído</option>
              <?php foreach ($brokers as $b): ?>
                <option value="<?= (int) $b['id'] ?>" <?= (int) ($lead['broker_id'] ?? 0) === (int) $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php endif; ?>
          <div class="col-12">
            <label class="form-label small mb-1">Imóvel Relacionado</label>
            <select name="property_id" class="form-select form-select-sm">
              <option value="">Nenhum</option>
              <?php foreach ($properties as $p): ?>
                <option value="<?= (int) $p['id'] ?>" <?= (int) ($lead['property_id'] ?? 0) === (int) $p['id'] ? 'selected' : '' ?>>[<?= e($p['internal_code']) ?>] <?= e($p['title']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label small mb-1">Cidade</label>
            <input type="text" name="city_interest" value="<?= e($lead['city_interest']) ?>" class="form-control form-control-sm">
          </div>
          <div class="col-6">
            <label class="form-label small mb-1">Bairro</label>
            <input type="text" name="neighborhood_interest" value="<?= e($lead['neighborhood_interest']) ?>" class="form-control form-control-sm">
          </div>
          <div class="col-6">
            <label class="form-label small mb-1">Valor Estimado</label>
            <input type="text" name="estimated_value" value="<?= e($lead['estimated_value']) ?>" class="form-control form-control-sm">
          </div>
          <div class="col-6">
            <label class="form-label small mb-1">Campanha</label>
            <input type="text" name="campaign" value="<?= e($lead['campaign']) ?>" class="form-control form-control-sm">
          </div>
          <div class="col-12">
            <label class="form-label small mb-1">Observações</label>
            <textarea name="notes" rows="4" class="form-control form-control-sm"><?= e($lead['notes']) ?></textarea>
          </div>
          <div class="col-12 mt-2">
            <button type="submit" class="btn btn-gold btn-sm w-100">Salvar Ficha do Lead</button>
          </div>
        </div>
      </form>
    </div>

    <!-- Rastreamento de Origem / UTM / LGPD -->
    <div class="admin-card mb-4 small">
      <h2 class="h6 text-warning text-uppercase mb-2">Origem, Marketing (UTM) & LGPD</h2>
      <div class="d-flex flex-column gap-1 text-secondary">
        <div><strong class="text-white">Origem:</strong> <?= e(lead_source_label((string) $lead['source'])) ?></div>
        <div><strong class="text-white">Entrada:</strong> <?= e(format_date_br($lead['created_at'], true)) ?></div>
        <div><strong class="text-white">UTM Source / Medium:</strong> <?= e(($lead['utm_source'] ?: '—') . ' / ' . ($lead['utm_medium'] ?: '—')) ?></div>
        <div><strong class="text-white">UTM Campaign:</strong> <?= e($lead['utm_campaign'] ?: '—') ?></div>
        <div><strong class="text-white">Consentimento LGPD:</strong> <?= !empty($lead['lgpd_consent']) ? 'Sim (' . format_date_br($lead['lgpd_consent_at'], true) . ')' : 'Não registrado' ?></div>
      </div>
    </div>

    <!-- Fotos enviadas por Proprietário -->
    <?php if (!empty($lead['attachments'])): ?>
    <div class="admin-card">
      <h2 class="h6 text-warning text-uppercase mb-3">Fotografias Enviadas pelo Proprietário</h2>
      <div class="row g-2">
        <?php foreach ($lead['attachments'] as $att): ?>
          <div class="col-6">
            <a href="<?= asset($att['file_path']) ?>" target="_blank" rel="noopener">
              <img src="<?= asset($att['file_path']) ?>" alt="<?= e($att['original_name']) ?>" class="img-fluid rounded border border-secondary" style="aspect-ratio:4/3;object-fit:cover;width:100%;">
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Ações Comerciais: Interações, Tarefas, Visitas, Propostas e Histórico -->
  <div class="col-lg-7">
    <!-- Abas de Ação Rápida -->
    <div class="admin-card mb-4">
      <ul class="nav nav-pills nav-fill mb-3 gap-1" role="tablist">
        <li class="nav-item"><button class="nav-link active btn-sm" data-bs-toggle="pill" data-bs-target="#tabInteracao" type="button">Registrar Interação</button></li>
        <li class="nav-item"><button class="nav-link btn-sm" data-bs-toggle="pill" data-bs-target="#tabTarefa" type="button">Tarefa de Retorno</button></li>
        <li class="nav-item"><button class="nav-link btn-sm" data-bs-toggle="pill" data-bs-target="#tabVisita" type="button">Agendar Visita</button></li>
        <li class="nav-item"><button class="nav-link btn-sm" data-bs-toggle="pill" data-bs-target="#tabProposta" type="button">Proposta</button></li>
      </ul>

      <div class="tab-content">
        <!-- Interação -->
        <div class="tab-pane fade show active" id="tabInteracao">
          <form method="POST" action="<?= url('/admin/crm/leads/' . $lead['id'] . '/interacoes') ?>">
            <?= csrf_field() ?>
            <div class="row g-2">
              <div class="col-md-4">
                <select name="interaction_type" class="form-select form-select-sm">
                  <option value="ligacao">Ligação telefônica</option>
                  <option value="whatsapp">Conversa WhatsApp</option>
                  <option value="email">E-mail</option>
                  <option value="reuniao">Reunião</option>
                  <option value="nota">Observação interna</option>
                </select>
              </div>
              <div class="col-md-8">
                <input type="text" name="title" class="form-control form-control-sm" placeholder="Resumo (ex.: Retorno telefônico sobre visita)">
              </div>
              <div class="col-12">
                <textarea name="description" rows="3" class="form-control form-control-sm" required placeholder="Descreva os detalhes da conversa ou ligação..."></textarea>
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-gold btn-sm">Registrar Interação</button>
              </div>
            </div>
          </form>
        </div>

        <!-- Tarefa -->
        <div class="tab-pane fade" id="tabTarefa">
          <form method="POST" action="<?= url('/admin/crm/leads/' . $lead['id'] . '/tarefas') ?>">
            <?= csrf_field() ?>
            <div class="row g-2">
              <div class="col-md-6">
                <input type="text" name="title" class="form-control form-control-sm" required placeholder="Título da tarefa (ex.: Ligar amanhã às 10h)">
              </div>
              <div class="col-md-3">
                <input type="datetime-local" name="due_at" class="form-control form-control-sm" required>
              </div>
              <div class="col-md-3">
                <select name="priority" class="form-select form-select-sm">
                  <option value="media">Prioridade Média</option>
                  <option value="alta">Prioridade Alta</option>
                  <option value="baixa">Prioridade Baixa</option>
                </select>
              </div>
              <div class="col-12">
                <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Observações da tarefa (opcional)"></textarea>
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-gold btn-sm">Criar Tarefa de Retorno</button>
              </div>
            </div>
          </form>
        </div>

        <!-- Visita -->
        <div class="tab-pane fade" id="tabVisita">
          <form method="POST" action="<?= url('/admin/crm/leads/' . $lead['id'] . '/visitas') ?>">
            <?= csrf_field() ?>
            <div class="row g-2">
              <div class="col-md-6">
                <select name="property_id" class="form-select form-select-sm">
                  <option value="">Imóvel (opcional)</option>
                  <?php foreach ($properties as $p): ?>
                    <option value="<?= (int) $p['id'] ?>" <?= (int) ($lead['property_id'] ?? 0) === (int) $p['id'] ? 'selected' : '' ?>>[<?= e($p['internal_code']) ?>] <?= e($p['title']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <input type="datetime-local" name="scheduled_at" class="form-control form-control-sm" required>
              </div>
              <div class="col-12">
                <input type="text" name="notes" class="form-control form-control-sm" placeholder="Observações do agendamento">
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-gold btn-sm">Agendar Visita</button>
              </div>
            </div>
          </form>
        </div>

        <!-- Proposta -->
        <div class="tab-pane fade" id="tabProposta">
          <form method="POST" action="<?= url('/admin/crm/leads/' . $lead['id'] . '/propostas') ?>">
            <?= csrf_field() ?>
            <div class="row g-2">
              <div class="col-md-4">
                <input type="text" name="proposed_value" class="form-control form-control-sm" required placeholder="Valor (ex.: 1450000)">
              </div>
              <div class="col-md-4">
                <input type="date" name="proposed_at" value="<?= date('Y-m-d') ?>" class="form-control form-control-sm">
              </div>
              <div class="col-md-4">
                <select name="property_id" class="form-select form-select-sm">
                  <option value="">Imóvel</option>
                  <?php foreach ($properties as $p): ?>
                    <option value="<?= (int) $p['id'] ?>" <?= (int) ($lead['property_id'] ?? 0) === (int) $p['id'] ? 'selected' : '' ?>>[<?= e($p['internal_code']) ?>] <?= e($p['title']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <textarea name="payment_conditions" rows="2" class="form-control form-control-sm" placeholder="Condições de pagamento, financiamento ou permuta..."></textarea>
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-gold btn-sm">Registrar Proposta</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Tarefas, Visitas e Propostas Registradas -->
    <?php if (!empty($lead['tasks']) || !empty($lead['visits']) || !empty($lead['proposals'])): ?>
    <div class="admin-card mb-4">
      <?php if (!empty($lead['tasks'])): ?>
        <h3 class="h6 text-warning text-uppercase mb-2">Tarefas de Retorno</h3>
        <div class="d-flex flex-column gap-2 mb-3">
          <?php foreach ($lead['tasks'] as $t): ?>
            <div class="p-2 rounded border border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
              <div class="<?= $t['status'] === 'concluida' ? 'text-decoration-line-through text-secondary' : '' ?>">
                <strong><?= e($t['title']) ?></strong>
                <div class="small text-secondary">Prazo: <?= e(format_date_br($t['due_at'], true)) ?> • Prioridade: <?= e(ucfirst($t['priority'])) ?></div>
              </div>
              <form method="POST" action="<?= url('/admin/crm/tarefas/' . $t['id'] . '/toggle') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm <?= $t['status'] === 'concluida' ? 'btn-success' : 'btn-outline-warning' ?>">
                  <i class="bi bi-check2"></i>
                </button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($lead['visits'])): ?>
        <h3 class="h6 text-warning text-uppercase mb-2">Visitas Agendadas</h3>
        <ul class="list-unstyled small mb-3">
          <?php foreach ($lead['visits'] as $v): ?>
            <li class="mb-1"><i class="bi bi-calendar-event text-warning me-2"></i><?= e(format_date_br($v['scheduled_at'], true)) ?> — <?= e($v['property_title'] ?: 'Visita geral') ?> (<?= e($v['status']) ?>)</li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if (!empty($lead['proposals'])): ?>
        <h3 class="h6 text-warning text-uppercase mb-2">Propostas Comerciais</h3>
        <ul class="list-unstyled small mb-0">
          <?php foreach ($lead['proposals'] as $pr): ?>
            <li class="mb-1"><i class="bi bi-file-earmark-text text-warning me-2"></i><strong><?= e(format_money($pr['proposed_value'])) ?></strong> em <?= e(format_date_br($pr['proposed_at'])) ?> — <?= e($pr['payment_conditions'] ?: 'Sem condições detalhadas') ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Linha do Tempo Completa -->
    <div class="admin-card">
      <h2 class="h6 text-warning text-uppercase mb-3">Histórico Completo do Cliente</h2>
      <?php if (empty($lead['interactions'])): ?>
        <p class="small text-secondary mb-0">Nenhuma interação registrada ainda.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($lead['interactions'] as $int): ?>
            <div class="p-3 rounded border border-secondary border-opacity-25 bg-black bg-opacity-25">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <div>
                  <span class="badge bg-secondary me-1"><?= e(strtoupper($int['interaction_type'])) ?></span>
                  <strong class="text-white"><?= e($int['title'] ?: 'Registro') ?></strong>
                </div>
                <small class="text-secondary"><?= e(format_date_br($int['created_at'], true)) ?></small>
              </div>
              <p class="small text-light mb-1" style="white-space:pre-line;"><?= e($int['description']) ?></p>
              <small class="text-secondary">Por: <?= e($int['user_name'] ?: 'Sistema Luxor') ?></small>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
