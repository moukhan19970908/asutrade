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

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'onec' => [
        'base_url' => env('ONEC_BASE_URL', 'https://oilservice.kz/kacopy/hs/AsuAutoV2'),
        'login' => env('ONEC_LOGIN', 'admin'),
        'password' => env('ONEC_PASSWORD'),
        'timeout' => (int) env('ONEC_TIMEOUT', 20),
        'verify_ssl' => filter_var(env('ONEC_VERIFY_SSL', true), FILTER_VALIDATE_BOOL),
        // Сколько секунд хранить в кэше историю покупок из 1С (0 — не кэшировать).
        'history_cache_ttl' => (int) env('ONEC_HISTORY_CACHE_TTL', 600),
        // Сколько секунд хранить в кэше уровни из 1С (по умолчанию 30 дней, 0 — не кэшировать).
        // Сбросить раньше: GET /api/getLevels?refresh=1 или php artisan cache:forget onec:levels
        'levels_cache_ttl' => (int) env('ONEC_LEVELS_CACHE_TTL', 2592000),
    ],

    'green_api' => [
        'api_url' => env('GREENAPI_API_URL', 'https://api.green-api.com'),
        'id_instance' => (string) env('GREENAPI_ID_INSTANCE', ''),
        'api_token' => (string) env('GREENAPI_API_TOKEN', ''),
        'timeout' => (int) env('GREENAPI_TIMEOUT', 20),
        'verify_ssl' => filter_var(env('GREENAPI_VERIFY_SSL', true), FILTER_VALIDATE_BOOL),
    ],

    'otp' => [
        'length' => (int) env('OTP_LENGTH', 4),
        // Срок жизни кода и интервал между отправками, секунды.
        'ttl' => (int) env('OTP_TTL', 300),
        'resend_interval' => (int) env('OTP_RESEND_INTERVAL', 60),
        'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 5),
        // Сколько секунд номер считается подтверждённым после ввода кода.
        'verification_ttl' => (int) env('OTP_VERIFICATION_TTL', 1800),
        // :code — сам код, :minutes — срок его действия.
        'message' => env(
            'OTP_MESSAGE',
            'Ваш код подтверждения ASU Auto: :code. Действителен :minutes мин. Никому не сообщайте его.',
        ),
        // Требовать подтверждённый номер в POST /api/createUser.
        'required_on_register' => filter_var(env('OTP_REQUIRED_ON_REGISTER', true), FILTER_VALIDATE_BOOL),
        // Требовать подтверждённый номер в POST /api/deleteAccount.
        'required_on_delete' => filter_var(env('OTP_REQUIRED_ON_DELETE', true), FILTER_VALIDATE_BOOL),
        // Номера для проверки приложения (App Store / Google Play): код в WhatsApp
        // не уходит, а всегда равен test_code. Несколько номеров — через запятую.
        'test_numbers' => array_values(array_filter(array_map(
            static fn ($number) => preg_replace('/\D+/', '', (string) $number),
            explode(',', (string) env('OTP_TEST_NUMBERS', '77058056564')),
        ))),
        'test_code' => (string) env('OTP_TEST_CODE', '1234'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
