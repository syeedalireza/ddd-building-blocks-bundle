# DDD Building Blocks Bundle

[![Latest Stable Version](https://poser.pugx.org/syeedalireza/ddd-building-blocks-bundle/v/stable)](https://packagist.org/packages/syeedalireza/ddd-building-blocks-bundle)
[![License](https://poser.pugx.org/syeedalireza/ddd-building-blocks-bundle/license)](https://packagist.org/packages/syeedalireza/ddd-building-blocks-bundle)
[![PHP Version](https://img.shields.io/badge/php-%5E8.2-blue)](https://www.php.net/)

Enterprise-grade **Domain-Driven Design (DDD)** tactical patterns implementation for Symfony applications. This bundle provides battle-tested, reusable building blocks that enable you to implement DDD principles with confidence and consistency.

## 🎯 Features

- **Value Objects**: Immutable, self-validating value objects with equality comparison
- **Aggregate Roots**: Base classes for aggregates with domain event tracking
- **Domain Events**: Event dispatcher integration with automatic recording
- **Specification Pattern**: Composable business rules with AND/OR/NOT operations
- **Repository Interfaces**: Standard contracts for domain repositories
- **Entity Traits**: Common entity functionality (timestamps, soft deletes, etc.)
- **Collection Helpers**: Domain-specific collection operations
- **100% Type-Safe**: Leverages PHP 8.2+ features (readonly, enums, etc.)

## 📦 Installation

```bash
composer require syeedalireza/ddd-building-blocks-bundle
```

Enable the bundle in `config/bundles.php`:

```php
return [
    // ...
    Syeedalireza\DDDBundle\DDDBuildingBlocksBundle::class => ['all' => true],
];
```

## 🚀 Quick Start

### Value Objects

```php
use Syeedalireza\DDDBundle\ValueObject\StringValueObject;

final class Email extends StringValueObject
{
    protected function validate(string $value): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address');
        }
    }
}

$email = new Email('alireza.aminzadeh@hotmail.com');
echo $email->value(); // alireza.aminzadeh@hotmail.com
```

### Aggregate Roots

```php
use Syeedalireza\DDDBundle\Aggregate\AggregateRoot;
use Syeedalireza\DDDBundle\Aggregate\EntityId;

final class Order extends AggregateRoot
{
    private OrderId $id;
    private Money $total;
    
    public function __construct(OrderId $id)
    {
        $this->id = $id;
        $this->recordEvent(new OrderCreated($id));
    }
    
    public function getId(): EntityId
    {
        return $this->id;
    }
}
```

### Specifications

```php
use Syeedalireza\DDDBundle\Specification\Specification;

final class PremiumCustomerSpecification implements Specification
{
    public function isSatisfiedBy($candidate): bool
    {
        return $candidate->totalSpent() > 10000;
    }
}

$isPremium = new PremiumCustomerSpecification();
$isActive = new ActiveCustomerSpecification();

// Compose specifications
$premiumAndActive = $isPremium->and($isActive);
```

## 📚 Documentation

- [Installation Guide](docs/installation.md)
- [Value Objects](docs/value-objects.md)
- [Aggregates & Entities](docs/aggregates.md)
- [Domain Events](docs/domain-events.md)
- [Specifications](docs/specifications.md)
- [Repository Pattern](docs/repositories.md)
- [Best Practices](docs/best-practices.md)
- [Architecture](docs/architecture.md)

## 🧪 Testing

```bash
# Run tests
composer test

# With coverage
composer test-coverage

# Static analysis
composer phpstan
composer psalm

# Code style
composer cs-check
composer cs-fix

# All quality checks
composer quality
```

## 🏗️ Architecture

This bundle follows **Clean Architecture** and **SOLID principles**, providing:

- **Framework Independence**: Pure domain logic without Symfony coupling
- **Testability**: 90%+ test coverage with comprehensive test suite
- **Flexibility**: Extensible base classes and interfaces
- **Performance**: Optimized for production use

## 🤝 Contributing

Contributions are welcome! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for details.

## 📄 License

This package is open-sourced software licensed under the [MIT license](LICENSE.md).

## 👨‍💻 Author

**Alireza Aminzadeh**
- Email: alireza.aminzadeh@hotmail.com
- GitHub: [@syeedalireza](https://github.com/syeedalireza)
- Packagist: [syeedalireza](https://packagist.org/users/syeedalireza/)

## 🌟 Related Packages

- [syeedalireza/architecture-patterns-lab](https://packagist.org/packages/syeedalireza/architecture-patterns-lab) - Academic research on architecture patterns
- [syeedalireza/laravel-eventsource](https://packagist.org/packages/syeedalireza/laravel-eventsource) - Event Sourcing for Laravel

---

⭐ If this package helps you build better domain models, please star it on GitHub!
