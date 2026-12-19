<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\LeadModel;
use App\Models\PropertyModel;

class DashboardController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requirePermission('dashboard.view');

        $period = (string) ($_GET['periodo'] ?? '30d');
        $dateTo = trim((string) ($_GET['ate'] ?? date('Y-m-d')));
        $dateFrom = trim((string) ($_GET['de'] ?? ''));

        if ($dateFrom === '') {
            $dateFrom = match ($period) {
                '7d' => date('Y-m-d', strtotime('-7 days')),
                '90d' => date('Y-m-d', strtotime('-90 days')),
                '365d' => date('Y-m-d', strtotime('-365 days')),
                'all' => '',
                default => date('Y-m-d', strtotime('-30 days')),
            };
        }

        $scopedBrokerId = Auth::can('crm.view_all') ? null : Auth::brokerId();
        $propertyStats = PropertyModel::dashboardStats();
        $leadMetrics = LeadModel::dashboardMetrics($dateFrom ?: null, $dateTo ?: null, $scopedBrokerId);
        $upcomingTasks = LeadModel::upcomingTasks(Auth::can('crm.view_all') ? null : Auth::id(), 6);
        $recentLeads = array_slice(LeadModel::filter([], $scopedBrokerId), 0, 6);

        $this->renderAdmin('admin/dashboard/index', [
            'pageTitle' => 'Painel de Indicadores',
            'period' => $period,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'propertyStats' => $propertyStats,
            'leadMetrics' => $leadMetrics,
            'upcomingTasks' => $upcomingTasks,
            'recentLeads' => $recentLeads,
        ]);
    }
}
