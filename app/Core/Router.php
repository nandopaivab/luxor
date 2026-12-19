<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\RedirectModel;

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, array $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, array $handler): void
    {
        $normalized = '/' . trim($pattern, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }
        $regex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $normalized);
        $this->routes[] = [
            'method' => $method,
            'pattern' => $normalized,
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        // Redirecionamentos 301/302 cadastrados no módulo de SEO
        if ($method === 'GET' && !str_starts_with($path, '/admin')) {
            try {
                $redirect = RedirectModel::findActiveBySource($path);
                if ($redirect) {
                    RedirectModel::incrementHits((int) $redirect['id']);
                    http_response_code((int) $redirect['status_code']);
                    header('Location: ' . $redirect['target_path']);
                    exit;
                }
            } catch (\Throwable) {
                // ignora se banco não estiver disponível
            }
        }

        $effectiveMethod = $method === 'HEAD' ? 'GET' : $method;

        foreach ($this->routes as $route) {
            if ($route['method'] !== $effectiveMethod) {
                continue;
            }
            if (preg_match($route['regex'], $path, $matches) === 1) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = urldecode($value);
                    }
                }
                [$class, $action] = $route['handler'];
                $controller = new $class();
                $controller->$action($params);
                return;
            }
        }

        // Fallback: página 404 personalizada
        http_response_code(404);
        echo View::render('errors/404', [
            'message' => 'O endereço solicitado não foi localizado ou pode ter sido removido.',
            'seo' => [
                'title' => 'Página não encontrada (404) | LUXOR Negócios Imobiliários',
                'description' => 'O endereço procurado não foi encontrado no site da Luxor Negócios Imobiliários.',
                'robots' => 'noindex, follow',
            ],
        ], 'layouts/site');
    }
}
