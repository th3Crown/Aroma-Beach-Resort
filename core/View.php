<?php
namespace Core;

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = null): string
    {
        $content = self::capture($view, $data);
        return $layout ? self::capture($layout, $data + ['content' => $content]) : $content;
    }

    private static function capture(string $view, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require BASE_PATH . "/app/Views/$view.php";
        return ob_get_clean();
    }
}
