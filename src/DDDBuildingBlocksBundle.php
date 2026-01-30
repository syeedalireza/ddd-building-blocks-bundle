<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

/**
 * DDD Building Blocks Bundle.
 *
 * Provides tactical Domain-Driven Design patterns for Symfony applications.
 */
final class DDDBuildingBlocksBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
