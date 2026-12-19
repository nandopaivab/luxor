<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\SettingModel;
use RuntimeException;

class View
{
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/site'): string
    {
        $viewPath = LUXOR_ROOT . '/app/Views/' . ltrim($template, '/') . '.php';
        if (!is_file($viewPath)) {
            throw new RuntimeException("View não encontrada: {$template}");
        }

        $settings = $data['settings'] ?? SettingModel::allAssoc();
        $authUser = Auth::user();
        $flashes = Session::pullFlashes();

        $shared = array_merge([
            'settings' => $settings,
            'authUser' => $authUser,
            'flashes' => $flashes,
            'currentPath' => parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/',
        ], $data);

        extract($shared, EXTR_SKIP);

        ob_start();
        require $viewPath;
        $content = (string) ob_get_clean();

        Session::clearOld();

        if ($layout === null) {
            return $content;
        }

        $layoutPath = LUXOR_ROOT . '/app/Views/' . ltrim($layout, '/') . '.php';
        if (!is_file($layoutPath)) {
            throw new RuntimeException("Layout não encontrado: {$layout}");
        }

        $shared['content'] = $content;
        extract($shared, EXTR_SKIP);

        ob_start();
        require $layoutPath;
        return (string) ob_get_clean();
    }
}
