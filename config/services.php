<?php

declare(strict_types=1);

return [
    'iiko' => [
        'url' => env('IIKO_API_URL', 'https://api-ru.iiko.services'),
        'api_login' => env('IIKO_API_LOGIN', ''),
        'organization_id' => env('IIKO_ORGANIZATION_ID', ''),
        'sync_minutes' => (int) env('IIKO_SYNC_MINUTES', 15),
    ],

    'redsms' => [
        'url' => env('REDSMS_API_URL', 'https://cp.redsms.ru/api'),
        'login' => env('REDSMS_LOGIN', ''),
        'api_key' => env('REDSMS_API_KEY', ''),
        'sender' => env('REDSMS_SENDER', ''),
        'route' => env('REDSMS_ROUTE', 'sms'),
        'test_code' => env('REDSMS_TEST_CODE', ''),
    ],

    'lime' => [
        'url' => env('LIME_API_URL', 'https://admin.lime-it.ru'),
        'token' => env('LIME_API_TOKEN', ''),
        'installation_id' => (int) env('LIME_INSTALLATION_ID', 0),
        'shop_url' => env('LIME_SHOP_URL', env('LIME_API_URL', 'https://admin.lime-it.ru')),
        'integration_id' => (int) env('LIME_INTEGRATION_ID', 0),
    ],

    'max' => [
        'url' => env('MAX_API_URL', 'https://platform-api.max.ru'),
        'token' => env('MAX_BOT_TOKEN', ''),
        'chat_id' => env('MAX_CHAT_ID', ''),
    ],

    'yookassa' => [
        'url' => env('YOOKASSA_API_URL', 'https://api.yookassa.ru/v3'),
        'shop_id' => env('YOOKASSA_SHOP_ID', ''),
        'secret_key' => env('YOOKASSA_SECRET_KEY', ''),
    ],

];
