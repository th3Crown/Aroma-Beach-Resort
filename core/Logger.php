<?php
namespace Core;

final class Logger
{
    public static function error(\Throwable $e): void
    {
        $line = sprintf("[%s] %s in %s:%d\n", date('c'), $e->getMessage(), $e->getFile(), $e->getLine());
        file_put_contents(BASE_PATH . '/storage/logs/app-' . date('Y-m-d') . '.log', $line, FILE_APPEND);
    }
}
g