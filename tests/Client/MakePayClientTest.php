<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\Tests\Client;

use MakePay\Bundle\MakePayBundle\Client\MakePayClient;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class MakePayClientTest extends TestCase
{
    public function testCreatesPaymentLinkWithPartnerHeaders(): void
    {
        $response = new MockResponse('{"paymentLink":{"uid":"plink_test"}}');
        $httpClient = new MockHttpClient($response, 'https://api.example.test');
        $client = new MakePayClient($httpClient, 'https://api.example.test/', 'mk_test', 'mksec_test');

        $payload = $client->createPaymentLink([
            'title' => 'Pro plan',
            'amount' => '49.00',
            'currency' => 'USD',
            'customerEmail' => 'customer@example.com',
        ]);

        self::assertSame('plink_test', $payload['paymentLink']['uid']);

        $requestOptions = $response->getRequestOptions();
        self::assertSame('https://api.example.test/api/partner/v1/makepay/payment-links', $response->getRequestUrl());
        self::assertSame('POST', $response->getRequestMethod());
        self::assertContains('X-MakeCrypto-Key-Id: mk_test', $requestOptions['headers']);
        self::assertContains('X-MakeCrypto-Key-Secret: mksec_test', $requestOptions['headers']);
        self::assertJsonStringEqualsJsonString(
            '{"status":"active","sendPaymentRequestEmail":true,"payload":{"title":"Pro plan","amount":"49.00","currency":"USD","customerEmail":"customer@example.com"}}',
            $requestOptions['body'],
        );
    }

    public function testRequiresCredentials(): void
    {
        $client = new MakePayClient(new MockHttpClient(), 'https://api.example.test', '', '');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('MakePay key ID and key secret must be configured.');

        $client->getPaymentLink('plink_test');
    }
}
