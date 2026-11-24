<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Customer notifications
    |--------------------------------------------------------------------------
    |
    | LOW_BALANCE_THRESHOLD is the wallet balance (in Naira) below which the
    | scheduled low-balance alert is sent. Set it to 0 to disable alerts.
    |
    */

    'datadial_number' => env('DATADIAL_NUMBER'),

    /*
    |--------------------------------------------------------------------------
    | Provider circuit breakers
    |--------------------------------------------------------------------------
    |
    | After this many consecutive failures a provider/service pair is marked
    | down for the cooldown period. Requests are then sent to the configured
    | fallback provider (when one is available) or fail fast with a clear
    | "provider unavailable" message instead of hanging on a dead endpoint.
    |
    */

    'provider_circuit' => [
        'failure_threshold' => (int) env('PROVIDER_FAILURE_THRESHOLD', 3),
        'cooldown_minutes' => (int) env('PROVIDER_COOLDOWN_MINUTES', 10),
    ],

    'provider_failover' => [
        'airtime' => [
            'primary' => 'mobilenig',
            'fallback' => 'vtpass',
        ],
        'data' => [
            'primary' => 'clubkonnect',
            'fallback' => null,
        ],
        'electricity' => [
            'primary' => 'vtpass',
            'fallback' => null,
        ],
    ],

    'team_wallet' => [
        'approval_minutes' => (int) env('TEAM_WALLET_APPROVAL_MINUTES', 30),
    ],

    'esim' => [
        'provider' => env('ESIM_PROVIDER', 'sandbox'),
    ],

    'low_balance_threshold' => (int) env('LOW_BALANCE_THRESHOLD', 500),

    'birthday' => [
        'gift_amount' => (int) env('BIRTHDAY_GIFT_AMOUNT', 1000),
        'min_account_age_days' => (int) env('BIRTHDAY_MIN_ACCOUNT_AGE_DAYS', 365),
    ],

    'support_first_response_hours' => (int) env('SUPPORT_FIRST_RESPONSE_HOURS', 24),

    'broadcast' => [
        'time_budget_seconds' => (int) env('BROADCAST_TIME_BUDGET', 45),
        'max_campaigns_per_run' => (int) env('BROADCAST_MAX_CAMPAIGNS', 3),
        'max_attempts' => (int) env('BROADCAST_MAX_ATTEMPTS', 3),
        'retry_backoff_minutes' => (int) env('BROADCAST_RETRY_BACKOFF', 15),
        'quiet_hours' => [
            'enabled' => filter_var(env('BROADCAST_QUIET_HOURS', true), FILTER_VALIDATE_BOOLEAN),
            'start' => (int) env('BROADCAST_QUIET_START', 21),
            'end' => (int) env('BROADCAST_QUIET_END', 7),
        ],
        'country_code' => env('BROADCAST_COUNTRY_CODE', '234'),
        'channels' => [
            'email' => [
                'label' => 'Email',
                'batch_size' => (int) env('BROADCAST_EMAIL_BATCH', 500),
                'delay_min_ms' => (int) env('BROADCAST_EMAIL_DELAY_MIN', 100),
                'delay_max_ms' => (int) env('BROADCAST_EMAIL_DELAY_MAX', 300),
                'daily_limit' => (int) env('BROADCAST_EMAIL_DAILY_LIMIT', 200000),
            ],
            'whatsapp' => [
                'label' => 'WhatsApp',
                'batch_size' => (int) env('BROADCAST_WHATSAPP_BATCH', 25),
                'delay_min_ms' => (int) env('BROADCAST_WHATSAPP_DELAY_MIN', 3000),
                'delay_max_ms' => (int) env('BROADCAST_WHATSAPP_DELAY_MAX', 8000),
                'daily_limit' => (int) env('BROADCAST_WHATSAPP_DAILY_LIMIT', 1000),
            ],
            'telegram' => [
                'label' => 'Telegram',
                'batch_size' => (int) env('BROADCAST_TELEGRAM_BATCH', 100),
                'delay_min_ms' => (int) env('BROADCAST_TELEGRAM_DELAY_MIN', 800),
                'delay_max_ms' => (int) env('BROADCAST_TELEGRAM_DELAY_MAX', 2000),
                'daily_limit' => (int) env('BROADCAST_TELEGRAM_DAILY_LIMIT', 20000),
            ],
            'in_app' => [
                'label' => 'In-app / Push',
                'batch_size' => (int) env('BROADCAST_PUSH_BATCH', 500),
                'delay_min_ms' => (int) env('BROADCAST_PUSH_DELAY_MIN', 0),
                'delay_max_ms' => (int) env('BROADCAST_PUSH_DELAY_MAX', 50),
                'daily_limit' => (int) env('BROADCAST_PUSH_DAILY_LIMIT', 0),
            ],
        ],
    ],
];
