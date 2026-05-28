<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class MakePayExtension extends Extension
{
    /**
     * @param array<int, array<string, mixed>> $configs
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        /** @var array{base_url: string, key_id: string, key_secret: string, webhook_secret: string} $config */
        $config = $this->processConfiguration(new Configuration(), $configs);

        $container->setParameter('make_pay.base_url', rtrim($config['base_url'], '/'));
        $container->setParameter('make_pay.key_id', $config['key_id']);
        $container->setParameter('make_pay.key_secret', $config['key_secret']);
        $container->setParameter('make_pay.webhook_secret', $config['webhook_secret']);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__ . '/../../config'));
        $loader->load('services.yaml');
    }
}
