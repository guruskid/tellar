<?php

namespace App\Exceptions;

use RuntimeException;

class ProviderUnavailableException extends RuntimeException
{
    public function __construct(
        public readonly string $provider,
        public readonly string $service,
        string $message = ''
    ) {
        parent::__construct($message ?: "The {$provider} {$service} provider is temporarily unavailable.");
    }
}
