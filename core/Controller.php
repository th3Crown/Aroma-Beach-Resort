<?php
namespace Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'layouts/main'): Response
    {
        return new Response(View::render($view, $data, $layout));
    }
    protected function json(array $data, int $status = 200): Response { return Response::json($data, $status); }
}
