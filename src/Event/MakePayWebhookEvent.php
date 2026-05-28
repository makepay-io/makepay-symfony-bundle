<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\Event;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\EventDispatcher\Event;

final class MakePayWebhookEvent extends Event
{
    public const NAME = 'make_pay.webhook';

    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        public readonly array $payload,
        public readonly Request $request,
    ) {
    }
}
