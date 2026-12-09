<?php

return [
    'catalog-server' => [
        'host' => env('RESOURCES_CATALOG_EXTERNAL_HOST'),
        /*
         * Seconds to wait for the catalog service, so a hung connection does not hold the caller until its Lambda
         * limit. Empty or 0 falls back to the SDK defaults (2 s / 10 s).
         */
        'connect_timeout_seconds' => env('RESOURCES_CATALOG_CONNECT_TIMEOUT_SECONDS', 2),
        'timeout_seconds' => env('RESOURCES_CATALOG_TIMEOUT_SECONDS', 10),
    ],
];
