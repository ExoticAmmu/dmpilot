<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL', 'https://dmpilot.test').'/auth/google/callback'),
        'enabled' => env('GOOGLE_LOGIN_ENABLED', true),
    ],

    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('FACEBOOK_REDIRECT_URI', env('APP_URL', 'https://dmpilot.test').'/auth/facebook/callback'),
        'enabled' => env('FACEBOOK_LOGIN_ENABLED', true),
    ],

    'instagram' => [
        'client_id' => env('INSTAGRAM_CLIENT_ID', env('INSTAGRAM_APP_ID')),
        'client_secret' => env('INSTAGRAM_CLIENT_SECRET', env('INSTAGRAM_APP_SECRET')),
        'redirect' => env('INSTAGRAM_REDIRECT_URI', env('APP_URL', 'https://dmpilot.test').'/app/instagram/callback'),
        'connect_redirect' => env('APP_URL', 'https://dmpilot.test').'/app/instagram/callback',
        'enabled' => env('INSTAGRAM_LOGIN_ENABLED', true),
    ],

];
