<?php
namespace Core;

final class Application
{
    public static Application $instance;
    public Router $router;

    public function __construct(public readonly string $basePath)
    {
        self::$instance = $this;
    }

    public function boot(): void
    {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        session_save_path($this->basePath . '/storage/sessions');
        session_start();
        $this->router = new Router();
        $router = $this->router;
        require $this->basePath . '/routes/web.php';
        require $this->basePath . '/routes/admin.php';
    }

    public function run(): void
    {
        try {
            $this->router->dispatch(Request::capture())->send();
        } catch (\Throwable $e) {
            Logger::error($e);
            (new Response(config('app.debug') ? $e->getMessage() : 'Server error', 500))->send();
        }
    }
}
