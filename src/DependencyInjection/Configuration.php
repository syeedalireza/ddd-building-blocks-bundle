<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * Bundle configuration.
 *
 * Defines the configuration tree for the DDD Building Blocks bundle.
 */
final class Configuration implements ConfigurationInterface
{
    /**
     * {@inheritdoc}
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('ddd_building_blocks');

        $treeBuilder->getRootNode()
            ->children()
                ->booleanNode('enable_event_dispatcher')
                    ->defaultTrue()
                    ->info('Enables the domain event dispatcher')
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
