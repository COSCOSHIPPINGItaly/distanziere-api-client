<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Distanziere API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Distanziere API integration for route calculation
    | and location services.
    |
    */

    'base_url' => env('DISTANZIERE_BASE_URL', 'https://distanziere.resdata.it/service/api'),

    'bearer_token' => env('DISTANZIERE_BEARER_TOKEN'),

    'timeout' => env('DISTANZIERE_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Long-term caching configuration for API responses. Cache is invalidated
    | automatically when the Distanziere API version changes.
    |
    */

    'cache' => [
        'enabled' => env('DISTANZIERE_CACHE_ENABLED', true),

        'store' => env('DISTANZIERE_CACHE_STORE'), // null = default store

        // Default TTL in seconds (30 days). Route info uses 1 year (31536000).
        'ttl' => env('DISTANZIERE_CACHE_TTL', 2592000),

        // Cache key prefix
        'prefix' => env('DISTANZIERE_CACHE_PREFIX', 'distanziere'),

        // Version cache key for invalidation
        'version_key' => env('DISTANZIERE_CACHE_VERSION_KEY', 'distanziere:api_version'),

        // Version check interval in seconds (1 hour)
        'version_check_ttl' => env('DISTANZIERE_VERSION_CHECK_TTL', 3600),

        // Specific TTLs for different endpoints (in seconds)
        'endpoint_ttl' => [
            'error_messages' => 2592000,   // 30 days
            'regions' => 31536000,         // 1 year
            'provinces' => 31536000,       // 1 year
            'points' => 2592000,           // 30 days
            'route:v1' => 31536000,        // 1 year
            'route:v2' => 31536000,        // 1 year
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    */

    'logging' => [
        'channel' => env('DISTANZIERE_LOG_CHANNEL', 'distanziere'),
        'level' => env('DISTANZIERE_LOG_LEVEL', 'info'),
    ],
];
