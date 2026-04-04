<?php

namespace Storno\Laravel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Storno\Laravel\Exceptions\InvalidSignatureException;

class VerifyStornoSignature
{
    /**
     * Verify the HMAC-SHA256 signature sent by Storno.
     *
     * Storno sends the signature in the X-Storno-Signature header as:
     *   sha256=<hex digest>
     *
     * The digest is computed over the raw request body using the webhook secret.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $secret = config('storno.webhook_secret');

        if (empty($secret)) {
            throw new InvalidSignatureException('Webhook secret is not configured.');
        }

        $signature = $request->header('X-Storno-Signature');

        if (empty($signature)) {
            throw new InvalidSignatureException('Missing X-Storno-Signature header.');
        }

        $rawBody = $request->getContent();
        $expected = 'sha256=' . hash_hmac('sha256', $rawBody, $secret);

        if (! hash_equals($expected, $signature)) {
            throw new InvalidSignatureException('Webhook signature verification failed.');
        }

        return $next($request);
    }
}
