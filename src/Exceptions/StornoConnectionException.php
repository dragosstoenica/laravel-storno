<?php

namespace Storno\Laravel\Exceptions;

use RuntimeException;

class StornoConnectionException extends RuntimeException
{
    public function __construct(string $message, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
