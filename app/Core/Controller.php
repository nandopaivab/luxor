<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $template, array $data = [], ?string $layout = 'layouts/site'): void
    {
        echo View::render($template, $data, $layout);
    }

    protected function renderAdmin(string $template, array $data = []): void
    {
        echo View::render($template, $data, 'layouts/admin');
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    protected function redirect(string $path, int $status = 302): never
    {
        http_response_code($status);
        header('Location: ' . $path);
        exit;
    }

    protected function verifyCsrfOrFail(bool $asJson = false): void
    {
        if (!Csrf::verify()) {
            if ($asJson) {
                $this->json(['ok' => false, 'message' => 'Token de segurança (CSRF) inválido ou expirado. Recarregue a página.'], 419);
                exit;
            }
            Session::flash('error', 'Sua sessão de formulário expirou. Por favor, tente enviar novamente.');
            $back = $_SERVER['HTTP_REFERER'] ?? '/';
            $this->redirect($back);
        }
    }

    protected function requireAuth(): void
    {
        if (!Auth::check()) {
            Session::flash('warning', 'Faça login para acessar o painel administrativo.');
            $this->redirect('/admin/login');
        }
    }

    protected function requirePermission(string $permission, bool $asJson = false): void
    {
        $this->requireAuth();
        if (!Auth::can($permission)) {
            if ($asJson) {
                $this->json(['ok' => false, 'message' => 'Você não tem permissão para realizar esta ação.'], 403);
                exit;
            }
            $this->abort403();
        }
    }

    protected function abort404(string $message = 'A página ou imóvel solicitado não foi encontrado.'): never
    {
        http_response_code(404);
        echo View::render('errors/404', [
            'message' => $message,
            'seo' => [
                'title' => 'Página não encontrada (404) | LUXOR Negócios Imobiliários',
                'description' => 'A página solicitada não foi encontrada no portal da Luxor Negócios Imobiliários.',
                'robots' => 'noindex, follow',
            ],
        ], 'layouts/site');
        exit;
    }

    protected function abort403(string $message = 'Acesso restrito ao seu perfil de usuário.'): never
    {
        http_response_code(403);
        echo View::render('errors/403', [
            'message' => $message,
            'pageTitle' => 'Acesso Negado',
        ], Auth::check() ? 'layouts/admin' : 'layouts/site');
        exit;
    }
}
