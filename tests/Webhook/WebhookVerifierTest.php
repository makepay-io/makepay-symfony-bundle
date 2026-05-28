<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\Tests\Webhook;

use MakePay\Bundle\MakePayBundle\Webhook\WebhookVerifier;
use PHPUnit\Framework\TestCase;

final class WebhookVerifierTest extends TestCase
{
    public function testVerifiesAndParsesSignedPayload(): void
    {
        $rawBody = '{"id":"evt_test","type":"payment_link.paid"}';
        $timestamp = time();
        $signature = hash_hmac('sha256', $timestamp . '.' . $rawBody, 'whsec_test');
        $verifier = new WebhookVerifier('whsec_test');

        self::assertTrue($verifier->verify($rawBody, 't=' . $timestamp . ',v1=' . $signature));
        self::assertSame('evt_test', $verifier->parse($rawBody, 't=' . $timestamp . ',v1=' . $signature)['id']);
    }

    public function testRejectsTamperedPayload(): void
    {
        $rawBody = '{"id":"evt_test"}';
        $timestamp = time();
        $signature = hash_hmac('sha256', $timestamp . '.' . $rawBody, 'whsec_test');
        $verifier = new WebhookVerifier('whsec_test');

        self::assertFalse($verifier->verify('{"id":"evt_changed"}', 't=' . $timestamp . ',v1=' . $signature));
    }
}
