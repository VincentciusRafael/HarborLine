<?php

return [
    // App version shown in footer and settings. Bump on release, not mid-development.
    'version' => env('APP_VERSION', '0.1.0'),

    'display_timezone' => env('DEFAULT_DISPLAY_TIMEZONE', 'Asia/Jakarta'),

    'legal' => [
        'entity_name' => env('LEGAL_ENTITY_NAME'),
        'support_email' => env('SUPPORT_EMAIL'),
    ],

    'sla' => [
        'uptime_target' => env('SLA_UPTIME_TARGET'),
        'credit_enabled' => env('SLA_CREDIT_ENABLED', false),
    ],

    'aliria_credit_url' => env('ALIRIA_CREDIT_URL'),

    'superadmin' => [
        'email' => env('SUPERADMIN_EMAIL'),
        'password' => env('SUPERADMIN_PASSWORD'),
    ],

    'queue_runner' => env('QUEUE_RUNNER', 'scheduler'),

    // Bumping this re-shows the consent screen on next request (spec 8.1 E7) — not a forced logout.
    'terms_version' => env('LEGAL_VERSION', '1'),
];
