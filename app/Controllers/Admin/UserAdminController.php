<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\UserModel;
use App\Services\ActivityLogger;
use App\Services\UploadService;

class UserAdminController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requirePermission('users.manage');
        $this->renderAdmin('admin/users/index', [
            'pageTitle' => 'Usuários, Perfis e Corretores',
            'users' => UserModel::all(),
            'roles' => UserModel::roles(),
        ]);
    }

    public function create(array $params = []): void
    {
        $this->requirePermission('users.manage');
        $this->renderAdmin('admin/users/form', [
            'pageTitle' => 'Novo Usuário / Corretor',
            'user' => null,
            'roles' => UserModel::roles(),
        ]);
    }

    public function store(array $params = []): void
    {
        $this->requirePermission('users.manage');
        $this->verifyCsrfOrFail();

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            Session::setOld($_POST);
            Session::flash('error', 'Informe nome válido, e-mail válido e senha com pelo menos 8 caracteres.');
            $this->redirect('/admin/usuarios/novo');
        }

        $data = $_POST;
        if (!empty($_FILES['photo']) && (int) ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            try {
                $uploaded = UploadService::uploadImage($_FILES['photo'], 'brokers', true);
                $data['photo'] = $uploaded['webp_path'] ?: $uploaded['file_path'];
            } catch (\Throwable $e) {
                Session::setOld($_POST);
                Session::flash('error', 'Erro no upload da foto: ' . $e->getMessage());
                $this->redirect('/admin/usuarios/novo');
            }
        }

        try {
            $userId = UserModel::create($data);
            ActivityLogger::log('user.create', 'user', $userId, "Usuário criado: {$name} ({$email})");
            Session::flash('success', 'Usuário cadastrado com sucesso.');
            $this->redirect('/admin/usuarios');
        } catch (\Throwable $e) {
            Session::setOld($_POST);
            Session::flash('error', 'Erro ao criar usuário (verifique se o e-mail já existe).');
            $this->redirect('/admin/usuarios/novo');
        }
    }

    public function edit(array $params = []): void
    {
        $this->requirePermission('users.manage');
        $id = (int) ($params['id'] ?? 0);
        $user = UserModel::find($id);
        if (!$user) {
            $this->abort404();
        }
        $this->renderAdmin('admin/users/form', [
            'pageTitle' => 'Editar Usuário: ' . $user['name'],
            'user' => $user,
            'roles' => UserModel::roles(),
        ]);
    }

    public function update(array $params = []): void
    {
        $this->requirePermission('users.manage');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);

        if (!empty($_POST['password']) && strlen((string) $_POST['password']) < 8) {
            Session::flash('error', 'Se optar por redefinir a senha, use ao menos 8 caracteres.');
            $this->redirect('/admin/usuarios/' . $id . '/editar');
        }

        $data = $_POST;
        // Impede o admin de desativar a si mesmo
        if ($id === Auth::id() && empty($data['is_active'])) {
            $data['is_active'] = 1;
        }

        if (!empty($_FILES['photo']) && (int) ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            try {
                $uploaded = UploadService::uploadImage($_FILES['photo'], 'brokers', true);
                $data['photo'] = $uploaded['webp_path'] ?: $uploaded['file_path'];
            } catch (\Throwable $e) {
                Session::flash('error', 'Erro no upload da foto: ' . $e->getMessage());
                $this->redirect('/admin/usuarios/' . $id . '/editar');
            }
        }

        try {
            UserModel::update($id, $data);
            ActivityLogger::log('user.update', 'user', $id, "Usuário #{$id} atualizado.");
            Session::flash('success', 'Usuário atualizado com sucesso.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Erro ao atualizar usuário: ' . $e->getMessage());
        }
        $this->redirect('/admin/usuarios');
    }

    public function logs(array $params = []): void
    {
        $this->requirePermission('logs.view');
        $this->renderAdmin('admin/users/logs', [
            'pageTitle' => 'Logs de Auditoria Administrativa',
            'logs' => UserModel::recentActivityLogs(150),
        ]);
    }
}
