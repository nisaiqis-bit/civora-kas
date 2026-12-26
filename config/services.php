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

    // Gateway WhatsApp (Fonnte) untuk fitur "Tagih" ke grup kelas
    'whatsapp' => [
        'endpoint' => env('WA_FONNTE_ENDPOINT', 'https://api.fonnte.com/send'),
        'token' => env('WA_FONNTE_TOKEN'),
        'group_id' => env('WA_GROUP_ID'), // contoh: 120363xxxxxxxxxxxx@g.us
        'jeda_menit' => (int) env('WA_TAGIH_JEDA_MENIT', 5), // cegah spam tombol Tagih
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
