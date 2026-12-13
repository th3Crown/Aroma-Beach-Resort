<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(function (string $class): void {
    $map = ['App\\' => BASE_PATH . '/app/', 'Core\\' => BASE_PATH . '/core/'];
    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) require $file;
            return;
        }
    }
});

require BASE_PATH . '/core/helpers.php';

Core\Env::load(BASE_PATH . '/.env');
date_default_timezone_set(config('app.timezone', 'Asia/Manila'));

$app = new Core\Application(BASE_PATH);
$app->boot();
return $app;
