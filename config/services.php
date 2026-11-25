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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'paystack' => [
        'base_url' => env('PAYSTACK_PAYMENT_URL', 'https://api.paystack.co'),
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'bank' => env('PAYSTACK_BANK'),
    ],

    'squad' => [
        'base_url' => env('SQUAD_API_URL', 'https://api-d.squadco.com'),
        'secret_key' => env('SQUAD_SECRET_KEY'),
        'public_key' => env('SQUAD_PUBLIC_KEY'),
    ],

    'mobilenig' => [
        'base_url' => env('MOBILENIG_API_KEY_URL', 'https://enterprise.mobilenig.com/api/v2/'),
        'secret_key' => env('MOBILENIG_API_KEY'),
        'public_key' => env('MOBILENIG_API_PUBLIC_KEY'),
    ],

    'clubkonnect' => [
        'url' => env('CLUBKONNECT_URL', 'https://www.nellobytesystems.com'),
        'user_id' => env('CLUBKONNECT_USER_ID'),
        'api_key' => env('CLUBKONNECT_API_KEY'),
    ],

    'vtpass' => [
        'url' => env('VT_PASS_URL', 'https://sandbox.vtpass.com'),
        'api_key' => env('VT_PASS_API_KEY'),
        'public_key' => env('VT_PASS_PUBLIC_KEY'),
        'secret_key' => env('VT_PASS_SECRET_KEY'),
    ],

    'tatum' => [
        'url' => env('TATUM_URL', 'https://api.tatum.io/v3'),
        'api_key' => env('TATUM_API_KEY'),
    ],

    'exchange_rate' => [
        'url' => env('EXCHANGE_RATE_URL', 'https://v6.exchangerate-api.com/v6'),
        'key' => env('EXCHANGE_RATE_API_KEY'),
    ],

    'simhardware' => [
        'url' => env('SIMHARDWARE_API_URL'),
        'username' => env('SIMHARDWARE_USERNAME'),
        'password' => env('SIMHARDWARE_PASSWORD'),
    ],

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-3.5-flash'),
    ],

    'whatsapp' => [
        'verify_token' => env('WHATSAPP_VERIFY_TOKEN'),
        'app_secret' => env('WHATSAPP_APP_SECRET'),
        'api_key' => env('WHATSAPP_API_KEY'),
        'api_url' => env('WHATSAPP_API_URL'),
        'sender' => env('WHATSAPP_API_SENDER'),
        'api_version' => env('WHATSAPP_API_VERSION', 'v22.0'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'access_token' => env('WHATSAPP_ACCESS_TOKEN'),
        'link' => env('WHATSAPP_LINK'),
    ],

    'telegram' => [
        'bots' => [
            'Tellarngbot' => [
                'token' => env('TELEGRAM_BOT_TOKEN'),
                'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET'),
            ],
        ],

        'default' => 'Tellarngbot', // Set the default bot name
        'link' => env('TELEGRAM_LINK'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Support mailbox (IMAP)
    |--------------------------------------------------------------------------
    |
    | When dedicated SUPPORT_IMAP_* values are not supplied, the existing SMTP
    | credentials are reused so the same support@ mailbox can be read and sent
    | from without duplicating secrets in the environment file.
    |
    */
    'support_imap' => [
        'host' => env('SUPPORT_IMAP_HOST', env('MAIL_HOST')),
        'port' => (int) env('SUPPORT_IMAP_PORT', env('SUPPORT_IMAP_ENCRYPTION', 'ssl') === 'ssl' ? 993 : 143),
        'encryption' => env('SUPPORT_IMAP_ENCRYPTION', env('MAIL_ENCRYPTION', 'ssl')),
        'validate_cert' => (bool) env('SUPPORT_IMAP_VALIDATE_CERT', true),
        'username' => env('SUPPORT_IMAP_USERNAME', env('MAIL_USERNAME')),
        'password' => env('SUPPORT_IMAP_PASSWORD', env('MAIL_PASSWORD')),
        'protocol' => 'imap',
        'folder' => env('SUPPORT_IMAP_FOLDER', 'INBOX'),
        'sync_limit' => (int) env('SUPPORT_IMAP_SYNC_LIMIT', 500),
        'mark_seen' => (bool) env('SUPPORT_IMAP_MARK_SEEN', false),
    ],

    'firebase' => [
        'credentials' => env('FIREBASE_CREDENTIALS'),
        'project_id' => env('FIREBASE_PROJECT_ID'),
    ],

];
