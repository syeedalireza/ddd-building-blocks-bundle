# Installation Guide

## Requirements

- PHP 8.2 or higher
- Symfony 6.4 or 7.x
- Composer

## Step 1: Install via Composer

```bash
composer require syeedalireza/ddd-building-blocks-bundle
```

## Step 2: Enable the Bundle

If you're using Symfony Flex, the bundle will be automatically enabled. Otherwise, add it manually to `config/bundles.php`:

```php
<?php

return [
    // ...
    Syeedalireza\DDDBundle\DDDBuildingBlocksBundle::class => ['all' => true],
];
```

## Step 3: Configuration (Optional)

Create a configuration file at `config/packages/ddd_building_blocks.yaml`:

```yaml
ddd_building_blocks:
    enable_event_dispatcher: true  # Default: true
```

## Verification

Run the following command to verify the bundle is properly installed:

```bash
php bin/console debug:container | grep ddd
```

You should see the DDD Building Blocks services listed.

## Next Steps

- Read the [Value Objects Guide](value-objects.md)
- Learn about [Aggregates and Entities](aggregates.md)
- Understand [Domain Events](domain-events.md)
- Explore [Specifications](specifications.md)
