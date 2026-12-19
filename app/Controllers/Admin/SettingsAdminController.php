<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\SettingModel;
use App\Services\ActivityLogger;
use App\Services\BackupService;

class SettingsAdminController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requirePermission('settings.manage');
        $this->renderAdmin('admin/settings/index', [
            'pageTitle' => 'Configurações, Integrações e Backups',
            'groupedSettings' => SettingModel::allGrouped(),
            'backups' => BackupService::listBackups(),
        ]);
    }

    public function update(array $params = []): void
    {
        $this->requirePermission('settings.manage');
        $this->verifyCsrfOrFail();

        $submitted = $_POST['settings'] ?? [];
        if (is_array($submitted)) {
            SettingModel::updateMany($submitted);
            ActivityLogger::log('settings.update', 'website_settings', null, 'Configurações gerais/integrações atualizadas.');
            Session::flash('success', 'Configurações salvas com sucesso!');
        }
        $this->redirect('/admin/configuracoes');
    }

    public function createBackup(array $params = []): void
    {
        $this->requirePermission('backup.manage');
        $this->verifyCsrfOrFail();

        try {
            $info = BackupService::generateSqlDump();
            ActivityLogger::log('backup.create', 'database', null, 'Backup SQL gerado: ' . $info['filename']);
            Session::flash('success', 'Backup gerado com sucesso: ' . $info['filename']);
        } catch (\Throwable $e) {
            Session::flash('error', 'Falha ao gerar backup: ' . $e->getMessage());
        }
        $this->redirect('/admin/configuracoes#backups');
    }

    public function downloadBackup(array $params = []): void
    {
        $this->requirePermission('backup.manage');
        $file = basename((string) ($params['file'] ?? ''));
        if (!str_ends_with($file, '.sql')) {
            $this->abort404();
        }
        $fullPath = LUXOR_ROOT . '/storage/backups/' . $file;
        if (!is_file($fullPath)) {
            $this->abort404();
        }

        ActivityLogger::log('backup.download', 'database', null, 'Download de backup: ' . $file);
        header('Content-Type: application/sql; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }
}
