<?php

return [
    'mercadopago' => [
        'public_key' => env('MP_PUBLIC_KEY'),
        'access_token' => env('MP_ACCESS_TOKEN'),
        'api_url' => env('MP_API_URL', 'https://api.mercadopago.com'),
    ],
];
