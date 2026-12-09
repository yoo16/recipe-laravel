<?php

return [
    'paths' => ['api/public/*'],
    'allowed_methods' => ['GET', 'OPTIONS'],
    // 例: CORS_ALLOWED_ORIGINS=http://localhost:5173,https://recipe-s01.example.com
    'allowed_origins' => array_filter(explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:5173'))),
    'allowed_origins_patterns' => array_filter([env('CORS_ALLOWED_ORIGIN_PATTERN')]),
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
