<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Africa's Talking Credentials
    |--------------------------------------------------------------------------
    |
    | Provide the credentials for Africa's Talking API. You can get these
    | from the Africa's Talking dashboard. Ensure these are stored in your
    | .env file for security and flexibility.
    |
    */

    'username' => env('AFRICASTALKING_USERNAME'),
    'api_key'  => env('AFRICASTALKING_API_KEY'),
    'voice_callback_token' => env('AFRICASTALKING_VOICE_CALLBACK_TOKEN'),
];
