<?php
namespace Core;

final class Validator
{
    public array $errors = [];

    public function __construct(private array $data, private array $rules) {}

    public function passes(): bool
    {
        foreach ($this->rules as $field => $rules) {
            foreach (explode('|', $rules) as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                $v = $this->data[$field] ?? null;
                $ok = match ($name) {
                    'required' => $v !== null && trim((string)$v) !== '',
                    'email'    => filter_var($v, FILTER_VALIDATE_EMAIL) !== false,
                    'int'      => filter_var($v, FILTER_VALIDATE_INT) !== false,
                    'date'     => (bool)strtotime((string)$v),
                    'min'      => (float)$v >= (float)$arg,
                    'minlen'   => mb_strlen((string)$v) >= (int)$arg,
                    'max'      => (float)$v <= (float)$arg,
                    default    => true,
                };
                if (!$ok) { $this->errors[$field][] = "$field failed $name"; break; }
            }
        }
        return !$this->errors;
    }
}
