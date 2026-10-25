<?php

declare(strict_types=1);

return [
    'app_id' => env('INSTAGRAM_APP_ID', env('INSTAGRAM_CLIENT_ID')),
    'app_secret' => env('INSTAGRAM_APP_SECRET', env('INSTAGRAM_CLIENT_SECRET')),
    'webhook_verify_token' => env('INSTAGRAM_WEBHOOK_VERIFY_TOKEN', 'dmpilot_meta_webhook_secret_verify_token'),
    'redirect_uri' => env('INSTAGRAM_REDIRECT_URI', env('APP_URL', 'https://dmpilot.test').'/instagram/callback'),
    'graph_version' => env('INSTAGRAM_GRAPH_VERSION', 'v23.0'),
    'graph_base' => env('INSTAGRAM_GRAPH_BASE', 'https://graph.instagram.com'),
    'oauth_token_url' => env('INSTAGRAM_OAUTH_TOKEN_URL', 'https://api.instagram.com/oauth/access_token'),

    'scopes' => [
        'instagram_business_basic',
        'instagram_business_manage_comments',
        'instagram_business_manage_messages',
    ],
    'webhook_fields' => ['comments', 'messages', 'messaging_postbacks', 'mentions'],

    'http' => [
        'timeout' => 10,
        'connect_timeout' => 5,
    ],

    'limits' => [
        'private_replies_per_hour' => (int) env('IG_PRIVATE_REPLIES_PER_HOUR', 600),
        'comment_replies_per_hour' => (int) env('IG_COMMENT_REPLIES_PER_HOUR', 600),
        'private_reply_window_days' => (int) env('IG_PRIVATE_REPLY_WINDOW_DAYS', 7),
        'messaging_window_hours' => (int) env('IG_MESSAGING_WINDOW_HOURS', 24),
        'public_reply_delay' => [10, 90], // seconds, [min, max]
        'follow_check_max_tries' => 3,
    ],

    'templates_with_quick_replies' => (bool) env('IG_TEMPLATES_WITH_QUICK_REPLIES', false),
    'store_raw_events' => (bool) env('IG_STORE_RAW_EVENTS', true),

    'token' => [
        'refresh_min_age_hours' => 24, // Meta requires token to be at least 24 h old
        'refresh_within_days' => 15,
    ],
];
