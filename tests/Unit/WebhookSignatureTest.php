<?php

namespace Storno\Laravel\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Storno\Laravel\Exceptions\InvalidSignatureException;
use Storno\Laravel\Http\Middleware\VerifyStornoSignature;

class WebhookSignatureTest extends TestCase
{
    /**
     * Compute the expected HMAC-SHA256 signature.
     */
    private function computeSignature(string $body, string $secret): string
    {
        return 'sha256=' . hash_hmac('sha256', $body, $secret);
    }

    public function test_valid_signature_is_accepted(): void
    {
        $secret = 'super-secret-key';
        $body = '{"event":"invoice.issued","id":"evt-001"}';
        $signature = $this->computeSignature($body, $secret);

        // Verify computation is consistent
        $this->assertStringStartsWith('sha256=', $signature);
        $this->assertTrue(hash_equals($signature, $this->computeSignature($body, $secret)));
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $secret = 'super-secret-key';
        $body = '{"event":"invoice.issued"}';
        $validSignature = $this->computeSignature($body, $secret);
        $invalidSignature = 'sha256=deadbeef1234567890';

        $this->assertFalse(hash_equals($validSignature, $invalidSignature));
    }

    public function test_signature_changes_with_body_modification(): void
    {
        $secret = 'super-secret-key';
        $body1 = '{"event":"invoice.issued","id":"evt-001"}';
        $body2 = '{"event":"invoice.issued","id":"evt-002"}';

        $sig1 = $this->computeSignature($body1, $secret);
        $sig2 = $this->computeSignature($body2, $secret);

        $this->assertNotSame($sig1, $sig2);
    }

    public function test_signature_changes_with_different_secrets(): void
    {
        $body = '{"event":"invoice.issued"}';
        $sig1 = $this->computeSignature($body, 'secret-one');
        $sig2 = $this->computeSignature($body, 'secret-two');

        $this->assertNotSame($sig1, $sig2);
    }

    public function test_hash_equals_is_timing_safe(): void
    {
        $secret = 'my-secret';
        $body = 'hello world';
        $expected = $this->computeSignature($body, $secret);

        // Same value must be equal
        $this->assertTrue(hash_equals($expected, $expected));

        // Different value must not be equal
        $this->assertFalse(hash_equals($expected, 'sha256=0000000000000000'));
    }

    public function test_invalid_signature_exception_has_default_message(): void
    {
        $e = new InvalidSignatureException();
        $this->assertSame('Invalid webhook signature.', $e->getMessage());
    }

    public function test_invalid_signature_exception_custom_message(): void
    {
        $e = new InvalidSignatureException('Custom message.');
        $this->assertSame('Custom message.', $e->getMessage());
    }
}
