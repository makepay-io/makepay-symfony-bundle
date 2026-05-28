<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\Client;

use Symfony\Contracts\HttpClient\HttpClientInterface;

final class MakePayClient
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $baseUrl,
        private readonly string $keyId,
        private readonly string $keySecret,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    public function createPaymentLink(array $payload, bool $sendPaymentRequestEmail = true, string $status = 'active'): array
    {
        return $this->request('POST', '/api/partner/v1/makepay/payment-links', [
            'status' => $status,
            'sendPaymentRequestEmail' => $sendPaymentRequestEmail,
            'payload' => $payload,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function getPaymentLink(string $uid): array
    {
        return $this->request('GET', '/api/partner/v1/makepay/payment-links/' . rawurlencode($uid));
    }

    /**
     * @param array<string, mixed> $customer
     *
     * @return array<string, mixed>
     */
    public function createCustomer(array $customer): array
    {
        return $this->request('POST', '/api/partner/v1/makepay/customers', $customer);
    }

    /**
     * @param array<string, mixed> $invoice
     *
     * @return array<string, mixed>
     */
    public function createBookkeepingInvoice(array $invoice): array
    {
        return $this->request('POST', '/api/partner/v1/makepay/bookkeeping/invoices', $invoice);
    }

    /**
     * @return array<string, mixed>
     */
    public function createInvoicePaymentLink(string $invoiceId, bool $sendPaymentRequestEmail = true, string $status = 'active'): array
    {
        return $this->request(
            'POST',
            '/api/partner/v1/makepay/bookkeeping/invoices/' . rawurlencode($invoiceId) . '/payment-link',
            [
                'status' => $status,
                'sendPaymentRequestEmail' => $sendPaymentRequestEmail,
            ],
        );
    }

    /**
     * @param array<string, mixed>|null $json
     *
     * @return array<string, mixed>
     */
    public function request(string $method, string $path, ?array $json = null): array
    {
        $this->assertConfigured();

        $options = [
            'headers' => [
                'Accept' => 'application/json',
                'X-MakeCrypto-Key-Id' => $this->keyId,
                'X-MakeCrypto-Key-Secret' => $this->keySecret,
            ],
        ];

        if ($json !== null) {
            $options['json'] = $json;
        }

        /** @var array<string, mixed> $payload */
        $payload = $this->httpClient
            ->request($method, rtrim($this->baseUrl, '/') . '/' . ltrim($path, '/'), $options)
            ->toArray(false);

        return $payload;
    }

    private function assertConfigured(): void
    {
        if ($this->keyId === '' || $this->keySecret === '') {
            throw new \RuntimeException('MakePay key ID and key secret must be configured.');
        }
    }
}
