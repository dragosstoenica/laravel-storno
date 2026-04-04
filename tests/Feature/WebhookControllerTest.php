<?php

namespace Storno\Laravel\Tests\Feature;

use Illuminate\Support\Facades\Event;
use Storno\Laravel\Events\InvoiceIssued;
use Storno\Laravel\Events\InvoicePaid;
use Storno\Laravel\Events\InvoiceRejected;
use Storno\Laravel\Events\InvoiceValidated;
use Storno\Laravel\Events\WebhookReceived;
use Storno\Laravel\Tests\TestCase;

class WebhookControllerTest extends TestCase
{
    private function computeSignature(string $body, string $secret): string
    {
        return 'sha256=' . hash_hmac('sha256', $body, $secret);
    }

    private function webhookPost(array $payload, ?string $signature = null): \Illuminate\Testing\TestResponse
    {
        $body = json_encode($payload);
        $secret = config('storno.webhook_secret');
        $sig = $signature ?? $this->computeSignature($body, $secret);

        return $this->call(
            method: 'POST',
            uri: '/storno/webhook',
            parameters: [],
            cookies: [],
            files: [],
            server: [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X_STORNO_SIGNATURE' => $sig,
            ],
            content: $body
        );
    }

    public function test_webhook_returns_ok_for_valid_signature(): void
    {
        Event::fake();

        $response = $this->webhookPost([
            'event' => 'invoice.issued',
            'id' => 'evt-001',
            'data' => ['invoiceId' => 'inv-001'],
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'ok']);
    }

    public function test_webhook_rejects_invalid_signature(): void
    {
        $response = $this->webhookPost(
            ['event' => 'invoice.issued'],
            'sha256=invalidsignature'
        );

        $response->assertStatus(500);
    }

    public function test_webhook_rejects_missing_signature(): void
    {
        $body = json_encode(['event' => 'invoice.issued']);

        $response = $this->call(
            method: 'POST',
            uri: '/storno/webhook',
            parameters: [],
            cookies: [],
            files: [],
            server: ['CONTENT_TYPE' => 'application/json'],
            content: $body
        );

        $response->assertStatus(500);
    }

    public function test_webhook_dispatches_webhook_received_event(): void
    {
        Event::fake();

        $this->webhookPost([
            'event' => 'invoice.issued',
            'id' => 'evt-001',
            'data' => [],
        ]);

        Event::assertDispatched(WebhookReceived::class);
    }

    public function test_webhook_dispatches_invoice_issued_event(): void
    {
        Event::fake();

        $this->webhookPost([
            'event' => 'invoice.issued',
            'id' => 'evt-001',
            'data' => ['invoiceId' => 'inv-001'],
        ]);

        Event::assertDispatched(InvoiceIssued::class, function (InvoiceIssued $e) {
            return $e->payload->event === 'invoice.issued';
        });
    }

    public function test_webhook_dispatches_invoice_validated_event(): void
    {
        Event::fake();

        $this->webhookPost([
            'event' => 'invoice.validated',
            'id' => 'evt-002',
            'data' => [],
        ]);

        Event::assertDispatched(InvoiceValidated::class);
        Event::assertNotDispatched(InvoiceIssued::class);
    }

    public function test_webhook_dispatches_invoice_rejected_event(): void
    {
        Event::fake();

        $this->webhookPost([
            'event' => 'invoice.rejected',
            'id' => 'evt-003',
            'data' => [],
        ]);

        Event::assertDispatched(InvoiceRejected::class);
    }

    public function test_webhook_dispatches_invoice_paid_event(): void
    {
        Event::fake();

        $this->webhookPost([
            'event' => 'invoice.paid',
            'id' => 'evt-004',
            'data' => [],
        ]);

        Event::assertDispatched(InvoicePaid::class);
    }

    public function test_webhook_dispatches_only_generic_event_for_unknown_type(): void
    {
        Event::fake();

        $this->webhookPost([
            'event' => 'some.unknown.event',
            'id' => 'evt-005',
            'data' => [],
        ]);

        Event::assertDispatched(WebhookReceived::class);
        Event::assertNotDispatched(InvoiceIssued::class);
        Event::assertNotDispatched(InvoiceValidated::class);
        Event::assertNotDispatched(InvoiceRejected::class);
        Event::assertNotDispatched(InvoicePaid::class);
    }

    public function test_webhook_payload_is_passed_correctly_to_event(): void
    {
        Event::fake();

        $this->webhookPost([
            'event' => 'invoice.paid',
            'id' => 'evt-pay-001',
            'data' => ['invoiceId' => 'inv-999', 'amount' => 150.00],
            'occurredAt' => '2026-04-04T12:00:00Z',
        ]);

        Event::assertDispatched(InvoicePaid::class, function (InvoicePaid $e) {
            return $e->payload->id === 'evt-pay-001'
                && $e->payload->data['invoiceId'] === 'inv-999'
                && $e->payload->occurredAt === '2026-04-04T12:00:00Z';
        });
    }
}
