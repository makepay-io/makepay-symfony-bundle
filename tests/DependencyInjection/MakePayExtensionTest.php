<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\Tests\DependencyInjection;

use MakePay\Bundle\MakePayBundle\Client\MakePayClient;
use MakePay\Bundle\MakePayBundle\DependencyInjection\MakePayExtension;
use MakePay\Bundle\MakePayBundle\Webhook\WebhookVerifier;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class MakePayExtensionTest extends TestCase
{
    public function testLoadsConfigurationAndServices(): void
    {
        $container = new ContainerBuilder();
        $extension = new MakePayExtension();

        $extension->load([
            [
                'base_url' => 'https://api.example.test/',
                'key_id' => 'mk_test',
                'key_secret' => 'mksec_test',
                'webhook_secret' => 'whsec_test',
            ],
        ], $container);

        self::assertSame('https://api.example.test', $container->getParameter('make_pay.base_url'));
        self::assertSame('mk_test', $container->getParameter('make_pay.key_id'));
        self::assertSame('mksec_test', $container->getParameter('make_pay.key_secret'));
        self::assertSame('whsec_test', $container->getParameter('make_pay.webhook_secret'));
        self::assertTrue($container->hasDefinition(MakePayClient::class));
        self::assertTrue($container->hasDefinition(WebhookVerifier::class));
    }
}
