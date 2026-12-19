<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\LeadModel;
use App\Models\PropertyModel;
use App\Models\UserModel;
use App\Services\ActivityLogger;

class CrmController extends Controller
{
    public function kanban(array $params = []): void
    {
        $this->requireCrmAccess();
        $filters = $this->extractFilters();
        $scopedBrokerId = Auth::can('crm.view_all') ? null : Auth::brokerId();
        $columns = LeadModel::kanbanBoard($filters, $scopedBrokerId);

        $this->renderAdmin('admin/crm/kanban', [
            'pageTitle' => 'CRM — Funil Kanban de Leads',
            'columns' => $columns,
            'filters' => $filters,
            'brokers' => UserModel::brokers(false),
            'statuses' => LeadModel::statuses(),
        ]);
    }

    public function list(array $params = []): void
    {
        $this->requireCrmAccess();
        $filters = $this->extractFilters();
        $scopedBrokerId = Auth::can('crm.view_all') ? null : Auth::brokerId();
        $leads = LeadModel::filter($filters, $scopedBrokerId);

        $this->renderAdmin('admin/crm/list', [
            'pageTitle' => 'CRM — Lista de Leads',
            'leads' => $leads,
            'filters' => $filters,
            'brokers' => UserModel::brokers(false),
            'statuses' => LeadModel::statuses(),
        ]);
    }

    public function create(array $params = []): void
    {
        $this->requirePermission('crm.create');
        $this->renderAdmin('admin/crm/create', [
            'pageTitle' => 'Cadastrar Novo Lead',
            'statuses' => LeadModel::statuses(),
            'brokers' => UserModel::brokers(false),
            'properties' => PropertyModel::allForSelect(),
        ]);
    }

    public function store(array $params = []): void
    {
        $this->requirePermission('crm.create');
        $this->verifyCsrfOrFail();

        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            Session::setOld($_POST);
            Session::flash('error', 'Informe o nome do cliente/lead.');
            $this->redirect('/admin/crm/leads/novo');
        }

        $data = $_POST;
        $data['source'] = trim((string) ($data['source'] ?? 'cadastro_manual')) ?: 'cadastro_manual';
        $data['lgpd_consent'] = !empty($data['lgpd_consent']) ? 1 : 0;
        $data['skip_contact_message'] = true;
        if (!Auth::can('crm.assign') && Auth::brokerId()) {
            $data['broker_id'] = Auth::brokerId();
        }

        $leadId = LeadModel::create($data, (int) Auth::id(), false);
        ActivityLogger::log('crm.lead_create', 'lead', $leadId, "Lead cadastrado manualmente: {$name}");
        Session::flash('success', 'Lead cadastrado no CRM com sucesso!');
        $this->redirect('/admin/crm/leads/' . $leadId);
    }

    public function show(array $params = []): void
    {
        $this->requireCrmAccess();
        $id = (int) ($params['id'] ?? 0);
        $lead = LeadModel::find($id);
        if (!$lead) {
            $this->abort404();
        }
        $this->assertCanAccessLead($lead);

        $this->renderAdmin('admin/crm/detail', [
            'pageTitle' => 'Lead #' . $lead['id'] . ' — ' . $lead['name'],
            'lead' => $lead,
            'statuses' => LeadModel::statuses(),
            'brokers' => UserModel::brokers(false),
            'users' => UserModel::all(),
            'properties' => PropertyModel::allForSelect(),
        ]);
    }

    public function update(array $params = []): void
    {
        $this->requirePermission('crm.edit');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        $lead = LeadModel::find($id);
        if (!$lead) {
            $this->abort404();
        }
        $this->assertCanAccessLead($lead);

        $data = $_POST;
        if (!Auth::can('crm.assign')) {
            unset($data['broker_id']);
        }

        LeadModel::update($id, $data, (int) Auth::id());
        ActivityLogger::log('crm.lead_update', 'lead', $id, "Lead atualizado: {$data['name']}");
        Session::flash('success', 'Dados do lead atualizados com sucesso.');
        $this->redirect('/admin/crm/leads/' . $id);
    }

    public function moveStageApi(array $params = []): void
    {
        $this->requirePermission('crm.edit', true);
        $this->verifyCsrfOrFail(true);

        $id = (int) ($params['id'] ?? 0);
        $lead = LeadModel::find($id);
        if (!$lead) {
            $this->json(['ok' => false, 'message' => 'Lead não encontrado.'], 404);
            return;
        }
        if (!Auth::can('crm.view_all') && Auth::brokerId() && !empty($lead['broker_id']) && (int) $lead['broker_id'] !== Auth::brokerId()) {
            $this->json(['ok' => false, 'message' => 'Sem permissão para movimentar este lead.'], 403);
            return;
        }

        $raw = file_get_contents('php://input');
        $payload = json_decode((string) $raw, true) ?: $_POST;
        $statusId = (int) ($payload['status_id'] ?? 0);

        $ok = LeadModel::moveStage($id, $statusId, (int) Auth::id());
        if (!$ok) {
            $this->json(['ok' => false, 'message' => 'Etapa comercial inválida.'], 422);
            return;
        }

        ActivityLogger::log('crm.lead_move_stage', 'lead', $id, "Lead #{$id} movido para etapa #{$statusId} no Kanban.");
        $this->json(['ok' => true]);
    }

    public function addInteraction(array $params = []): void
    {
        $this->requirePermission('crm.edit');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        $lead = LeadModel::find($id);
        if (!$lead) {
            $this->abort404();
        }
        $this->assertCanAccessLead($lead);

        $type = trim((string) ($_POST['interaction_type'] ?? 'nota'));
        $title = trim((string) ($_POST['title'] ?? ucfirst($type)));
        $desc = trim((string) ($_POST['description'] ?? ''));

        if ($desc === '') {
            Session::flash('error', 'Descreva a interação realizada.');
            $this->redirect('/admin/crm/leads/' . $id);
        }

        LeadModel::addInteraction($id, (int) Auth::id(), $type, $title, $desc, null, null, true);
        Session::flash('success', 'Interação registrada no histórico do cliente.');
        $this->redirect('/admin/crm/leads/' . $id);
    }

    public function addTask(array $params = []): void
    {
        $this->requirePermission('crm.edit');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        $lead = LeadModel::find($id);
        if (!$lead) {
            $this->abort404();
        }
        $this->assertCanAccessLead($lead);

        if (empty($_POST['title']) || empty($_POST['due_at'])) {
            Session::flash('error', 'Informe o título e a data/hora da tarefa de retorno.');
            $this->redirect('/admin/crm/leads/' . $id);
        }

        LeadModel::addTask($id, $_POST, (int) Auth::id());
        Session::flash('success', 'Tarefa de retorno agendada com sucesso.');
        $this->redirect('/admin/crm/leads/' . $id);
    }

    public function toggleTask(array $params = []): void
    {
        $this->requirePermission('crm.edit');
        $this->verifyCsrfOrFail();
        $taskId = (int) ($params['taskId'] ?? 0);
        LeadModel::toggleTask($taskId, (int) Auth::id());
        Session::flash('success', 'Status da tarefa atualizado.');
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/admin/crm');
    }

    public function addVisit(array $params = []): void
    {
        $this->requirePermission('crm.edit');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        $lead = LeadModel::find($id);
        if (!$lead) {
            $this->abort404();
        }
        $this->assertCanAccessLead($lead);

        if (empty($_POST['scheduled_at'])) {
            Session::flash('error', 'Informe a data e hora da visita.');
            $this->redirect('/admin/crm/leads/' . $id);
        }

        LeadModel::addVisit($id, $_POST, (int) Auth::id());
        Session::flash('success', 'Visita registrada na agenda do lead.');
        $this->redirect('/admin/crm/leads/' . $id);
    }

    public function addProposal(array $params = []): void
    {
        $this->requirePermission('crm.edit');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        $lead = LeadModel::find($id);
        if (!$lead) {
            $this->abort404();
        }
        $this->assertCanAccessLead($lead);

        if (empty($_POST['proposed_value'])) {
            Session::flash('error', 'Informe o valor da proposta.');
            $this->redirect('/admin/crm/leads/' . $id);
        }

        LeadModel::addProposal($id, $_POST, (int) Auth::id());
        Session::flash('success', 'Proposta comercial registrada com sucesso.');
        $this->redirect('/admin/crm/leads/' . $id);
    }

    public function destroy(array $params = []): void
    {
        $this->requirePermission('crm.delete');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        LeadModel::delete($id);
        ActivityLogger::log('crm.lead_delete', 'lead', $id, "Lead #{$id} excluído.");
        Session::flash('success', 'Lead removido do CRM.');
        $this->redirect('/admin/crm/lista');
    }

    private function requireCrmAccess(): void
    {
        $this->requireAuth();
        if (!Auth::can('crm.view_all') && !Auth::can('crm.view_own')) {
            $this->abort403();
        }
    }

    private function assertCanAccessLead(array $lead): void
    {
        if (Auth::can('crm.view_all')) {
            return;
        }
        if (Auth::brokerId() && !empty($lead['broker_id']) && (int) $lead['broker_id'] !== Auth::brokerId()) {
            $this->abort403('Este lead está atribuído a outro corretor.');
        }
    }

    private function extractFilters(): array
    {
        return [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'status_id' => trim((string) ($_GET['status_id'] ?? '')),
            'broker_id' => trim((string) ($_GET['broker_id'] ?? '')),
            'source' => trim((string) ($_GET['source'] ?? '')),
            'interest_type' => trim((string) ($_GET['interest_type'] ?? '')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to' => trim((string) ($_GET['date_to'] ?? '')),
            'unattended' => !empty($_GET['unattended']) ? '1' : '',
        ];
    }
}
