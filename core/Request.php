<?php
namespace Core;

final class Request
{
    public array $params = [];

    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $query,
        public readonly array $body,
        public readonly array $files,
    ) {}

    public static function capture(): self
    {
        $base = parse_url(config('app.url'), PHP_URL_PATH) ?? '';
        $base = rawurldecode($base);
        $uri  = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
        $path = '/' . trim(substr($uri, strlen($base)), '/');
        $method = strtoupper($_POST['_method'] ?? $_SERVER['REQUEST_METHOD']);
        return new self($method, $path, $_GET, $_POST, $_FILES);
    }

    public function input(string $key, mixed $default = null): mixed { return $this->body[$key] ?? $this->query[$key] ?? $default; }
    public function isJson(): bool { return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'json'); }
}
