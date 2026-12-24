<?php

return [

    /*
    |--------------------------------------------------------------------------
    | StockFlow Backend API
    |--------------------------------------------------------------------------
    |
    | The mobile app is a client of an external StockFlow Laravel API. Point it
    | at any host by changing STOCKFLOW_API_DOMAIN (or STOCKFLOW_API_URL for a
    | full origin override) in .env — no code changes required.
    |
    */

    'api_url' => env('STOCKFLOW_API_URL'),

    'api_scheme' => env('STOCKFLOW_API_SCHEME', 'http'),

    'api_domain' => env('STOCKFLOW_API_DOMAIN', 'stockflow.test'),

    'api_prefix' => env('STOCKFLOW_API_PREFIX', 'api'),

    'timeout' => (int) env('STOCKFLOW_API_TIMEOUT', 20),

    'token_key' => 'stockflow_api_token',

    'user_key' => 'stockflow_api_user',

];
