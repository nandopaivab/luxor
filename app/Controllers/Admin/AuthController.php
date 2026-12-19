<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\UserModel;
use App\Services\ActivityLogger;

class AuthController extends Controller
{
    public function loginForm(array $params = []): void
    {
        if (!Database::isConnected()) {
            $this->redirect('/instalar');
        }
        if (Auth::check()) {
            $this->redirect('/admin');
        }
        $this->render('admin/login', [
            'pageTitle' => 'Acesso Administrativo | LUXOR',
        ], null);
    }

    public function login(array $params = []): void
    {
        $this->verifyCsrfOrFail();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            Session::flash('error', 'Informe seu e-mail e senha.');
            $this->redirect('/admin/login');
        }

        $res = Auth::attempt($email, $password);
        if (!$res['ok']) {
            Session::setOld(['email' => $email]);
            Session::flash('error', $res['message']);
            $this->redirect('/admin/login');
        }

        Session::flash('success', $res['message']);
        $this->redirect('/admin');
    }

    public function logout(array $params = []): void
    {
        $this->verifyCsrfOrFail();
        Auth::logout();
        $this->redirect('/admin/login');
    }

    public function changePasswordForm(array $params = []): void
    {
        $this->requireAuth();
        $this->renderAdmin('admin/users/password', [
            'pageTitle' => 'Alterar Minha Senha',
        ]);
    }

    public function changePassword(array $params = []): void
    {
        $this->requireAuth();
        $this->verifyCsrfOrFail();

        $newPwd = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        if (strlen($newPwd) < 8) {
            Session::flash('error', 'A nova senha deve ter pelo menos 8 caracteres.');
            $this->redirect('/admin/minha-senha');
        }
        if ($newPwd !== $confirm) {
            Session::flash('error', 'A confirmação da senha não confere.');
            $this->redirect('/admin/minha-senha');
        }

        UserModel::updatePassword((int) Auth::id(), $newPwd);
        ActivityLogger::log('auth.password_changed', 'user', (int) Auth::id(), 'Usuário alterou a própria senha.');
        Session::flash('success', 'Senha atualizada com sucesso!');
        $this->redirect('/admin');
    }
}
