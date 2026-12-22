<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

class View
{
    private string $viewsPath;

    public function __construct(string $viewsPath)
    {
        $this->viewsPath = rtrim($viewsPath, '/\\');
    }

    public function render(string $template, array $data = []): string
    {
        $filePath = $this->resolvePath($template);

        if (!is_file($filePath)) {
            throw new RuntimeException(sprintf('Vue introuvable : "%s" (%s).', $template, $filePath));
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $filePath;

        return (string) ob_get_clean();
    }

    public function renderWithLayout(string $template, array $data = [], string $layout = 'layouts/main'): string
    {
        $content = $this->render($template, $data);

        return $this->render($layout, array_merge($data, [
            'content' => $content,
        ]));
    }

    private function resolvePath(string $template): string
    {
        $relative = ltrim(str_replace('\\', '/', $template), '/');
        if (!str_ends_with($relative, '.php')) {
            $relative .= '.php';
        }

        return $this->viewsPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    }
}
