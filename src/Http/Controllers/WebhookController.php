<?php

namespace Storno\Laravel\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Storno\Laravel\DTOs\WebhookPayload;
use Storno\Laravel\Events\InvoiceIssued;
use Storno\Laravel\Events\InvoicePaid;
use Storno\Laravel\Events\InvoiceRejected;
use Storno\Laravel\Events\InvoiceValidated;
use Storno\Laravel\Events\WebhookReceived;

class WebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $payload = new WebhookPayload($request->all());

        event(new WebhookReceived($payload));

        match ($payload->event) {
            'invoice.issued' => event(new InvoiceIssued($payload)),
            'invoice.validated' => event(new InvoiceValidated($payload)),
            'invoice.rejected' => event(new InvoiceRejected($payload)),
            'invoice.paid' => event(new InvoicePaid($payload)),
            default => null,
        };

        return response()->json(['status' => 'ok']);
    }
}
