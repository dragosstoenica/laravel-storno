<?php

namespace Storno\Laravel\Exceptions;

use RuntimeException;

class InvalidSignatureException extends RuntimeException
{
    public function __construct(string $message = 'Invalid webhook signature.')
    {
        parent::__construct($message);
    }
}
