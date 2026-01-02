<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
        'payment/webhook',
        'chat/whatsapp',
        'chat/telegram',
        'handle-transaction',
        'call/webhook',
        'club/webhook',
        'whatsapp/webhook',
        'payment/squad',
        'payment/gtbank',
        'gateway',
    ];
}
