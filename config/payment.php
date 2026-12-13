<?php
return [
    'enabled'        => env('PAYMENT_ENABLED', 'false') === 'true',
    'gateway'        => 'paymongo',
    'secret_key'     => env('PAYMONGO_SECRET_KEY'),
    'webhook_secret' => env('PAYMONGO_WEBHOOK_SECRET'),
    'base_url'       => 'https://api.paymongo.com/v1',
];
