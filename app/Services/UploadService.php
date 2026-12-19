<?php
declare(strict_types=1);

namespace App\Services;

use RuntimeException;

class UploadService
{
    public static function uploadImage(array $file, string $subFolder = 'imoveis', bool $tryWebp = true): array
    {
        if (!isset($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Falha no envio do arquivo de imagem.');
        }

        $maxSize = (int) app_config('uploads.max_size_bytes', 8 * 1024 * 1024);
        if ((int) ($file['size'] ?? 0) <= 0 || (int) $file['size'] > $maxSize) {
            $mb = round($maxSize / (1024 * 1024), 1);
            throw new RuntimeException("O arquivo excede o limite máximo permitido ({$mb} MB).");
        }

        $tmpPath = (string) $file['tmp_name'];
        if (!is_uploaded_file($tmpPath) && app_config('env') === 'production') {
            throw new RuntimeException('Arquivo de upload inválido.');
        }

        // Valida MIME real via finfo
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
        $allowed = (array) app_config('uploads.allowed_mimes', [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ]);

        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Formato de imagem não permitido. Envie apenas JPG, PNG ou WebP.');
        }

        // Valida cabeçalho real da imagem
        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo === false) {
            throw new RuntimeException('O arquivo enviado não é uma imagem válida.');
        }

        $safeFolder = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', trim($subFolder, '/')) ?: 'misc';
        $destDir = LUXOR_ROOT . '/public/uploads/' . $safeFolder;
        if (!is_dir($destDir) && !mkdir($destDir, 0755, true) && !is_dir($destDir)) {
            throw new RuntimeException('Não foi possível criar o diretório de uploads.');
        }

        $ext = $allowed[$mime];
        $baseName = date('Ymd_His') . '_' . bin2hex(random_bytes(8));
        $fileName = $baseName . '.' . $ext;
        $fullPath = $destDir . '/' . $fileName;

        $moved = is_uploaded_file($tmpPath)
            ? move_uploaded_file($tmpPath, $fullPath)
            : copy($tmpPath, $fullPath);

        if (!$moved) {
            throw new RuntimeException('Não foi possível salvar a imagem no servidor.');
        }

        @chmod($fullPath, 0644);

        $publicPath = '/uploads/' . $safeFolder . '/' . $fileName;
        $webpPublicPath = ($ext === 'webp') ? $publicPath : null;

        // Conversão automática para WebP quando GD estiver disponível
        if ($tryWebp && $ext !== 'webp' && app_config('uploads.convert_webp', true) && function_exists('imagewebp')) {
            $webpFull = $destDir . '/' . $baseName . '.webp';
            if (self::convertToWebp($fullPath, $webpFull, $mime, (int) app_config('uploads.webp_quality', 82))) {
                $webpPublicPath = '/uploads/' . $safeFolder . '/' . $baseName . '.webp';
            }
        }

        return [
            'file_path' => $publicPath,
            'webp_path' => $webpPublicPath,
            'original_name' => substr((string) ($file['name'] ?? $fileName), 0, 255),
            'mime_type' => $mime,
            'file_size' => (int) ($file['size'] ?? 0),
        ];
    }

    public static function normalizeMultipleFiles(array $filesField): array
    {
        $result = [];
        if (!isset($filesField['name'])) {
            return $result;
        }
        if (!is_array($filesField['name'])) {
            if ((int) ($filesField['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $result[] = $filesField;
            }
            return $result;
        }
        $count = count($filesField['name']);
        for ($i = 0; $i < $count; $i++) {
            if ((int) ($filesField['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $result[] = [
                'name' => $filesField['name'][$i],
                'type' => $filesField['type'][$i] ?? '',
                'tmp_name' => $filesField['tmp_name'][$i] ?? '',
                'error' => $filesField['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $filesField['size'][$i] ?? 0,
            ];
        }
        return $result;
    }

    public static function deletePublicFile(?string $publicPath): void
    {
        if (!$publicPath || !str_starts_with($publicPath, '/uploads/')) {
            return;
        }
        $realBase = realpath(LUXOR_ROOT . '/public/uploads');
        $target = realpath(LUXOR_ROOT . '/public' . $publicPath);
        if ($realBase && $target && str_starts_with($target, $realBase) && is_file($target)) {
            @unlink($target);
        }
    }

    private static function convertToWebp(string $src, string $dst, string $mime, int $quality): bool
    {
        try {
            $img = match ($mime) {
                'image/jpeg' => function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($src) : false,
                'image/png' => function_exists('imagecreatefrompng') ? @imagecreatefrompng($src) : false,
                default => false,
            };
            if (!$img) {
                return false;
            }
            if ($mime === 'image/png') {
                imagepalettetotruecolor($img);
                imagealphablending($img, true);
                imagesavealpha($img, true);
            }
            $ok = @imagewebp($img, $dst, max(50, min(95, $quality)));
            imagedestroy($img);
            if ($ok) {
                @chmod($dst, 0644);
            }
            return $ok;
        } catch (\Throwable) {
            return false;
        }
    }
}
