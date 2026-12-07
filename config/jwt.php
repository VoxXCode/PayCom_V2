<?php

return [
    'secret'    => env('JWT_SECRET', env('APP_KEY', 'paycom-bld-laravel-jwt-secret-key-2026')),
    'issuer'    => env('JWT_ISSUER', 'paycom-bld'),
    'algorithm' => 'HS256',
    'ttl'       => (int) env('JWT_TTL', 86400),
];

