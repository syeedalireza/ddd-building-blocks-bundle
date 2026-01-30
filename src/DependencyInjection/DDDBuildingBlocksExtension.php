<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Syeedalireza\DDDBundle\DomainEvent\EventDispatcher;

/**
 * DDD Building Blocks Extension.
 *
 * Configures and registers DDD services in the container.
 */
final class DDDBuildingBlocksExtension extends Extension
{
    /**
     * {@inheritdoc}
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        // Register Event Dispatcher if enabled
        if ($config['enable_event_dispatcher']) {
            $container->register(EventDispatcher::class)
                ->setAutowired(true)
                ->setPublic(false);
        }

        // Auto-configure specifications
        $container->registerForAutoconfiguration(\Syeedalireza\DDDBundle\Specification\Specification::class)
            ->addTag('ddd.specification');

        // Auto-configure repositories
        $container->registerForAutoconfiguration(\Syeedalireza\DDDBundle\Repository\RepositoryInterface::class)
            ->addTag('ddd.repository');
    }

    /**
     * {@inheritdoc}
     */
    public function getAlias(): string
    {
        return 'ddd_building_blocks';
    }
}
