<?php

namespace Storno\Laravel\Events;

use Storno\Laravel\DTOs\WebhookPayload;

class WebhookReceived
{
    public function __construct(
        public readonly WebhookPayload $payload,
    ) {}
}
