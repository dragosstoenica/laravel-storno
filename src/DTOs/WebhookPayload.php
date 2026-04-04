<?php

namespace Storno\Laravel\DTOs;

class WebhookPayload
{
    public string $event;
    public string $id;
    public array $data;
    public ?string $occurredAt;
    public array $raw;

    public function __construct(array $payload)
    {
        $this->raw = $payload;
        $this->event = $payload['event'] ?? '';
        $this->id = $payload['id'] ?? '';
        $this->data = $payload['data'] ?? [];
        $this->occurredAt = $payload['occurredAt'] ?? null;
    }

    public function toArray(): array
    {
        return $this->raw;
    }
}
