<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\PageModel;
use App\Models\RedirectModel;
use App\Services\ActivityLogger;

class PageAdminController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requirePermission('pages.manage');
        $this->renderAdmin('admin/pages/index', [
            'pageTitle' => 'Páginas, SEO Local e Redirecionamentos 301',
            'pages' => PageModel::all(),
            'redirects' => RedirectModel::all(),
        ]);
    }

    public function create(array $params = []): void
    {
        $this->requirePermission('pages.manage');
        $this->renderAdmin('admin/pages/form', [
            'pageTitle' => 'Nova Página Local de SEO',
            'page' => null,
        ]);
    }

    public function store(array $params = []): void
    {
        $this->requirePermission('pages.manage');
        $this->verifyCsrfOrFail();

        if (empty($_POST['title'])) {
            Session::flash('error', 'Informe o título da página.');
            $this->redirect('/admin/paginas/nova');
        }

        try {
            $id = PageModel::create($_POST, (int) Auth::id());
            ActivityLogger::log('page.create', 'page', $id, "Página criada: {$_POST['title']}");
            Session::flash('success', 'Página criada com sucesso!');
            $this->redirect('/admin/paginas/' . $id . '/editar');
        } catch (\Throwable $e) {
            Session::flash('error', 'Erro ao criar página (verifique se o slug já existe).');
            $this->redirect('/admin/paginas/nova');
        }
    }

    public function edit(array $params = []): void
    {
        $this->requirePermission('pages.manage');
        $id = (int) ($params['id'] ?? 0);
        $page = PageModel::find($id);
        if (!$page) {
            $this->abort404();
        }
        $this->renderAdmin('admin/pages/form', [
            'pageTitle' => 'Editar Página & SEO: ' . $page['title'],
            'page' => $page,
        ]);
    }

    public function update(array $params = []): void
    {
        $this->requirePermission('pages.manage');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);

        try {
            PageModel::update($id, $_POST, (int) Auth::id());
            ActivityLogger::log('page.update', 'page', $id, "Página e SEO atualizados: {$_POST['title']}");
            Session::flash('success', 'Página e metadados de SEO salvos com sucesso.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Erro ao atualizar página: ' . $e->getMessage());
        }
        $this->redirect('/admin/paginas/' . $id . '/editar');
    }

    public function destroy(array $params = []): void
    {
        $this->requirePermission('pages.manage');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        if (PageModel::delete($id)) {
            ActivityLogger::log('page.delete', 'page', $id, "Página #{$id} removida.");
            Session::flash('success', 'Página removida.');
        } else {
            Session::flash('warning', 'Páginas do sistema não podem ser excluídas.');
        }
        $this->redirect('/admin/paginas');
    }

    public function storeRedirect(array $params = []): void
    {
        $this->requirePermission('seo.manage');
        $this->verifyCsrfOrFail();

        $src = trim((string) ($_POST['source_path'] ?? ''));
        $dst = trim((string) ($_POST['target_path'] ?? ''));
        $code = (int) ($_POST['status_code'] ?? 301);

        if ($src === '' || $dst === '') {
            Session::flash('error', 'Informe o caminho de origem e o destino do redirecionamento.');
            $this->redirect('/admin/paginas#redirecionamentos');
        }

        try {
            RedirectModel::create($src, $dst, $code);
            ActivityLogger::log('seo.redirect_create', 'seo_redirect', null, "Redirecionamento {$code}: {$src} -> {$dst}");
            Session::flash('success', 'Redirecionamento 301 cadastrado.');
        } catch (\Throwable) {
            Session::flash('error', 'Já existe um redirecionamento para essa origem.');
        }
        $this->redirect('/admin/paginas#redirecionamentos');
    }

    public function deleteRedirect(array $params = []): void
    {
        $this->requirePermission('seo.manage');
        $this->verifyCsrfOrFail();
        RedirectModel::delete((int) ($params['id'] ?? 0));
        Session::flash('success', 'Redirecionamento removido.');
        $this->redirect('/admin/paginas#redirecionamentos');
    }
}
