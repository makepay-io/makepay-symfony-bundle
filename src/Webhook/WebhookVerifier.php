<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\Webhook;

final class WebhookVerifier
{
    public function __construct(private readonly string $webhookSecret = '')
    {
    }

    public function verify(string $rawBody, ?string $signatureHeader, ?string $secret = null, int $toleranceSeconds = 300): bool
    {
        $secret = $secret ?? $this->webhookSecret;
        if ($secret === '' || $signatureHeader === null || trim($signatureHeader) === '') {
            return false;
        }

        $parts = $this->parseSignatureHeader($signatureHeader);
        $timestamp = (int) ($parts['t'] ?? 0);
        $signature = strtolower((string) ($parts['v1'] ?? ''));

        if ($timestamp <= 0 || $signature === '' || !ctype_xdigit($signature)) {
            return false;
        }

        if (abs(time() - $timestamp) > $toleranceSeconds) {
            return false;
        }

        // MakePay signs the exact timestamp.raw_body bytes delivered to Symfony.
        $expected = hash_hmac('sha256', $timestamp . '.' . $rawBody, $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * @return array<string, mixed>
     */
    public function parse(string $rawBody, ?string $signatureHeader, ?string $secret = null, int $toleranceSeconds = 300): array
    {
        if (!$this->verify($rawBody, $signatureHeader, $secret, $toleranceSeconds)) {
            throw new \RuntimeException('Invalid MakePay signature.');
        }

        /** @var array<string, mixed>|null $payload */
        $payload = json_decode($rawBody, true);
        if (!is_array($payload)) {
            throw new \RuntimeException('Invalid MakePay webhook JSON body.');
        }

        return $payload;
    }

    /**
     * @return array<string, string>
     */
    private function parseSignatureHeader(string $signatureHeader): array
    {
        $parts = [];
        foreach (explode(',', $signatureHeader) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, '');
            if ($key !== '') {
                $parts[$key] = $value;
            }
        }

        return $parts;
    }
}
