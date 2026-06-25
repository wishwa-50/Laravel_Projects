<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'storage/*'],

    'allowed_methods' => ['*'],

    // 'allowed_origins' => [env('FRONTEND_URL', 'http://192.168.1.14:8082')],
    'allowed_origins' => ['http://172.30.60.105:3039','http://192.168.1.10:8082','http://192.168.1.13:8082','http://192.168.1.13:8083','http://192.168.1.13:8080','http://192.168.1.13:8081','https://hjphr-staging.vitalone.lk','http://192.168.1.12:8082','https://hjplanding.vitalone.lk','http://localhost:4173','https://hjpfe.vitalone.lk', 'http://192.168.1.17:8082' , 'http://192.168.100.11:8082','http://192.168.1.18:8082','http://192.168.1.17:8082/','http://192.168.1.13:8082','https://hirujayaplantationsystem.com','https://hjhrm.hirujayaplantationsystem.com'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
