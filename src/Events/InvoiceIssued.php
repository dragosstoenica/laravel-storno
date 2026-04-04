<?php

namespace Storno\Laravel\Events;

use Storno\Laravel\DTOs\WebhookPayload;

class InvoiceIssued
{
    public function __construct(
        public readonly WebhookPayload $payload,
    ) {}
}
