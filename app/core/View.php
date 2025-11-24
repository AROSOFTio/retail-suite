<?php
declare(strict_types=1);

class View
{
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        global $appConfig;

        $viewPath = BASE_PATH . '/app/views/' . ltrim($view, '/') . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo "View {$view} not found";
            return;
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        if ($layout) {
            $layoutPath = BASE_PATH . '/app/views/' . ltrim($layout, '/') . '.php';
            if (!file_exists($layoutPath)) {
                http_response_code(500);
                echo "Layout {$layout} not found";
                return;
            }

            require $layoutPath;
            return;
        }

        echo $content;
    }
}
