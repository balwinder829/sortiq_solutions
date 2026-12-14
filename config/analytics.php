<?php

return [

    'main_domain' => env('MAIN_DOMAIN'),

    'domain' => env('ANALYTICS_DOMAIN'),

    'enabled' => env('ANALYTICS_ENABLED', false),

    'ads_redirect_url' => env('ADS_ANALYTICS_REDIRECT_URL'),

    /*
    |--------------------------------------------------------------------------
    | Authorized Analytics Users
    |--------------------------------------------------------------------------
    */

    'owner_ids' => array_values(array_filter(
        array_map('intval', explode(',', env('ANALYTICS_OWNER_IDS', ''))),
        fn ($id) => $id > 0
    )),

    /*
    |--------------------------------------------------------------------------
    | Analytics Session
    |--------------------------------------------------------------------------
    */

    'session_cookie' => env(
        'ANALYTICS_SESSION_COOKIE',
        'sortiq_analytics_session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Analytics OTP Settings
    |--------------------------------------------------------------------------
    */

    'otp_email' => env('ANALYTICS_OTP_EMAIL'),

    'otp_expiry_minutes' => (int) env(
        'ANALYTICS_OTP_EXPIRY_MINUTES', 2
    ),

    /*
    |--------------------------------------------------------------------------
    | Analytics Session Security
    |--------------------------------------------------------------------------
    */

    'idle_timeout_minutes' => (int) env(
        'ANALYTICS_IDLE_TIMEOUT_MINUTES', 15
    ),

    'max_login_minutes' => (int) env(
        'ANALYTICS_MAX_LOGIN_MINUTES', 120
    ),

    'otp_resend_seconds' => (int) env(
        'ANALYTICS_OTP_RESEND_SECONDS', 60
    ),

    'otp_max_attempts' => (int) env(
        'ANALYTICS_OTP_MAX_ATTEMPTS', 5
    ),

];