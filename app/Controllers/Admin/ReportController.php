<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\LeadModel;
use App\Models\PropertyModel;
use App\Services\ActivityLogger;
use App\Services\ExportService;

class ReportController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requirePermission('reports.view');

        $dateFrom = trim((string) ($_GET['de'] ?? date('Y-m-d', strtotime('-90 days'))));
        $dateTo = trim((string) ($_GET['ate'] ?? date('Y-m-d')));

        $leadMetrics = LeadModel::dashboardMetrics($dateFrom ?: null, $dateTo ?: null, null);
        $propertyStats = PropertyModel::dashboardStats();

        $this->renderAdmin('admin/reports/index', [
            'pageTitle' => 'Relatórios e Exportação',
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'leadMetrics' => $leadMetrics,
            'propertyStats' => $propertyStats,
        ]);
    }

    public function exportLeads(array $params = []): void
    {
        $this->requirePermission('crm.export');

        $format = strtolower(trim((string) ($_GET['formato'] ?? 'csv')));
        $filters = [
            'date_from' => trim((string) ($_GET['de'] ?? '')),
            'date_to' => trim((string) ($_GET['ate'] ?? '')),
            'status_id' => trim((string) ($_GET['status_id'] ?? '')),
            'broker_id' => trim((string) ($_GET['broker_id'] ?? '')),
            'source' => trim((string) ($_GET['source'] ?? '')),
        ];

        $scopedBroker = Auth::can('crm.view_all') ? null : Auth::brokerId();
        $leads = LeadModel::filter($filters, $scopedBroker);

        $headers = [
            'ID', 'Nome', 'Telefone', 'WhatsApp', 'E-mail', 'Interesse',
            'Imóvel Relacionado', 'Cidade', 'Bairro', 'Valor Estimado',
            'Origem', 'Campanha', 'UTM Source', 'UTM Medium', 'UTM Campaign',
            'Etapa Atual', 'Corretor Responsável', 'Consentimento LGPD', 'Data de Entrada', 'Observações',
        ];

        $rows = [];
        foreach ($leads as $l) {
            $rows[] = [
                $l['id'],
                $l['name'],
                $l['phone'],
                $l['whatsapp'],
                $l['email'],
                lead_interest_label((string) $l['interest_type']),
                trim(($l['property_code'] ?? '') . ' ' . ($l['property_title'] ?? '')),
                $l['city_interest'],
                $l['neighborhood_interest'],
                $l['estimated_value'] ? format_money($l['estimated_value']) : '',
                lead_source_label((string) $l['source']),
                $l['campaign'],
                $l['utm_source'],
                $l['utm_medium'],
                $l['utm_campaign'],
                $l['status_name'],
                $l['broker_name'] ?: 'Não atribuído',
                !empty($l['lgpd_consent']) ? 'Sim' : 'Não',
                format_date_br($l['created_at'], true),
                str_replace(["\r", "\n"], ' ', (string) ($l['notes'] ?? '')),
            ];
        }

        ActivityLogger::log('report.export_leads', 'lead', null, 'Exportação de ' . count($rows) . " leads em formato {$format}.");

        $filename = 'luxor_leads_' . date('Ymd_His');
        if ($format === 'excel' || $format === 'xls') {
            ExportService::downloadExcel($filename, 'Leads Luxor', $headers, $rows);
        }
        ExportService::downloadCsv($filename, $headers, $rows);
    }

    public function exportProperties(array $params = []): void
    {
        $this->requirePermission('reports.view');

        $format = strtolower(trim((string) ($_GET['formato'] ?? 'csv')));
        $result = PropertyModel::search(['sort' => 'recent'], 1, 2000, false);

        $headers = [
            'Código', 'Título', 'Tipo', 'Finalidade', 'Status', 'Publicado',
            'Valor Venda', 'Valor Locação', 'Condomínio', 'IPTU Anual',
            'Área Construída', 'Área Terreno', 'Quartos', 'Suítes', 'Vagas',
            'Bairro', 'Cidade', 'UF', 'Corretor', 'Visualizações', 'URL',
        ];

        $rows = [];
        foreach ($result['items'] as $p) {
            $rows[] = [
                $p['internal_code'],
                $p['title'],
                $p['type_name'],
                purpose_label((string) $p['purpose']),
                property_status_label((string) $p['status']),
                !empty($p['is_published']) ? 'Sim' : 'Não',
                $p['price'] ? format_money($p['price']) : '',
                $p['rent_price'] ? format_money($p['rent_price']) : '',
                $p['condo_fee'] ? format_money($p['condo_fee']) : '',
                $p['iptu_annual'] ? format_money($p['iptu_annual']) : '',
                $p['built_area'],
                $p['land_area'],
                $p['bedrooms'],
                $p['suites'],
                $p['parking_spaces'],
                $p['neighborhood_name'],
                $p['city_name'],
                $p['uf'],
                $p['broker_name'],
                $p['views_count'],
                base_url('/imoveis/' . $p['slug']),
            ];
        }

        ActivityLogger::log('report.export_properties', 'property', null, 'Exportação de ' . count($rows) . " imóveis em formato {$format}.");

        $filename = 'luxor_imoveis_' . date('Ymd_His');
        if ($format === 'excel' || $format === 'xls') {
            ExportService::downloadExcel($filename, 'Imóveis Luxor', $headers, $rows);
        }
        ExportService::downloadCsv($filename, $headers, $rows);
    }
}
