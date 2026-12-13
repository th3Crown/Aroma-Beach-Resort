<?php
namespace Core;

final class Router
{
    private array $routes = [];
    private array $groupStack = [];

    public function get(string $p, array $h, array $mw = []): void  { $this->add('GET', $p, $h, $mw); }
    public function post(string $p, array $h, array $mw = []): void { $this->add('POST', $p, $h, $mw); }

    public function group(array $opts, callable $cb): void
    {
        $this->groupStack[] = $opts;
        $cb($this);
        array_pop($this->groupStack);
    }

    private function add(string $method, string $path, array $handler, array $mw): void
    {
        $prefix = '';
        $groupMw = [];
        foreach ($this->groupStack as $g) {
            $prefix .= $g['prefix'] ?? '';
            $groupMw = [...$groupMw, ...($g['middleware'] ?? [])];
        }
        $full  = rtrim($prefix . $path, '/') ?: '/';
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $full) . '$#';
        $this->routes[$method][] = ['regex' => $regex, 'handler' => $handler, 'mw' => [...$groupMw, ...$mw]];
    }

    public function dispatch(Request $req): Response
    {
        foreach ($this->routes[$req->method] ?? [] as $r) {
            if (!preg_match($r['regex'], $req->path, $m)) continue;
            $req->params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            $core = fn(Request $q) => $this->invoke($r['handler'], $q);
            $pipeline = array_reduce(
                array_reverse($r['mw']),
                fn($next, $class) => fn(Request $q) => (new $class)->handle($q, $next),
                $core
            );
            return $pipeline($req);
        }
        return new Response(View::render('errors/404', [], 'layouts/main'), 404);
    }

    private function invoke(array $handler, Request $req): Response
    {
        [$class, $method] = $handler;
        $result = (new $class)->$method($req);
        return $result instanceof Response ? $result : new Response((string)$result);
    }
}
