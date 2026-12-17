<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('APP_URL').'/oauth/callback/google',
    ],
    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('APP_URL').'/oauth/callback/facebook',
    ],
    'youtube' => [
        'api_key' => env('YOUTUBE_API_KEY', ''),
    ],
    'brevo' => [
        'sync_enabled' => env('BREVO_SYNC_ENABLED', false),
        'api_key' => env('BREVO_API_KEY', ''),
        'list_id' => (int) env('BREVO_LIST_ID'),
    ],
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
        'enabled' => env('TURNSTILE_ENABLED', true),
    ],
    'webhook_base_url' => env('WEBHOOK_BASE_URL'),
    'oauth_services' => ['google', 'facebook'],
];
