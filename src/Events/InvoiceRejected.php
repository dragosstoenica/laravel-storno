<?php

namespace Storno\Laravel\Events;

use Storno\Laravel\DTOs\WebhookPayload;

class InvoiceRejected
{
    public function __construct(
        public readonly WebhookPayload $payload,
    ) {}
}
