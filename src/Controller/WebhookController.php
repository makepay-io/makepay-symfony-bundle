<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\Controller;

use MakePay\Bundle\MakePayBundle\Event\MakePayWebhookEvent;
use MakePay\Bundle\MakePayBundle\Webhook\WebhookVerifier;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final class WebhookController
{
    public function __construct(
        private readonly WebhookVerifier $webhookVerifier,
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $payload = $this->webhookVerifier->parse(
                $request->getContent(),
                $request->headers->get('X-MakePay-Signature'),
            );
        } catch (\RuntimeException $exception) {
            return new JsonResponse(['ok' => false, 'error' => $exception->getMessage()], 401);
        }

        $this->eventDispatcher->dispatch(
            new MakePayWebhookEvent($payload, $request),
            MakePayWebhookEvent::NAME,
        );

        return new JsonResponse(['ok' => true]);
    }
}
