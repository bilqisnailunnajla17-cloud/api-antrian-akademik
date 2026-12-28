<?php

return [

    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'PATCH', 'PUT', 'DELETE', 'OPTIONS'],

    // Hanya frontend resmi dari .env; JANGAN '*' di produksi (OWASP API8)
    'allowed_origins' => array_values(array_filter(
        array_map('trim', explode(',', (string) env('CORS_ALLOWED_ORIGINS', 'http://localhost:8000,http://127.0.0.1:8000,http://localhost:5173')))
    )),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Authorization', 'Content-Type', 'Accept', 'X-CSRF-TOKEN', 'X-Requested-With'],

    'exposed_headers' => ['Location', 'Retry-After'],

    'max_age' => 3600,

    // Token dikirim lewat header Authorization, bukan cookie lintas domain
    'supports_credentials' => false,

];
