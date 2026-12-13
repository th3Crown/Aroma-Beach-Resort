<?php
namespace App\Requests;

use Core\Validator;

final class ReservationRequest
{
    public static function validate(array $in): Validator
    {
        return new Validator($in, [
            'accommodation_id' => 'required|int',
            'check_in'         => 'required|date',
            'check_out'        => 'required|date',
            'guests'           => 'required|int|min:1',
        ]);
    }
}
