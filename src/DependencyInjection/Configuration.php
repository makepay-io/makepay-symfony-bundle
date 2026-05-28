<?php

declare(strict_types=1);

namespace MakePay\Bundle\MakePayBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('make_pay');

        $treeBuilder->getRootNode()
            ->children()
                ->scalarNode('base_url')
                    ->defaultValue('https://www.makecrypto.io')
                    ->info('MakePay Partner API base URL.')
                ->end()
                ->scalarNode('key_id')
                    ->defaultValue('')
                    ->info('MakePay merchant key ID.')
                ->end()
                ->scalarNode('key_secret')
                    ->defaultValue('')
                    ->info('MakePay merchant key secret.')
                ->end()
                ->scalarNode('webhook_secret')
                    ->defaultValue('')
                    ->info('MakePay webhook signing secret.')
                ->end()
            ->end();

        return $treeBuilder;
    }
}
