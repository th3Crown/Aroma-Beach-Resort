<?php
namespace Core;

final class Response
{
    public function __construct(private string $body = '', private int $status = 200, private array $headers = []) {}

    public static function json(array $data, int $status = 200): self
    {
        return new self(json_encode($data), $status, ['Content-Type' => 'application/json']);
    }

    public function send(): void
    {
        http_response_code($this->status);
        foreach ($this->headers as $k => $v) header("$k: $v");
        echo $this->body;
    }
}
