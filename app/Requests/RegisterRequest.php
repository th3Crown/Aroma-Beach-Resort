<?php
namespace App\Requests;

use Core\Validator;

final class RegisterRequest
{
    public static function validate(array $in): Validator
    {
        return new Validator($in, [
            'name'     => 'required',
            'mobile'   => 'required',
            'email'    => 'required|email',
            'password' => 'required|minlen:8',
        ]);
    }
}
