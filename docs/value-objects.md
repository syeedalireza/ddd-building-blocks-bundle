# Value Objects

Value Objects are immutable objects that are defined by their attributes rather than a unique identity. They implement equality based on their values and enforce validation rules.

## Why Use Value Objects?

1. **Immutability**: Once created, they cannot be changed
2. **Self-validation**: They validate themselves on construction
3. **Type safety**: Prevent primitive obsession
4. **Expressiveness**: Make your domain model more explicit

## Creating Value Objects

### Using AbstractValueObject

```php
use Syeedalireza\DDDBundle\ValueObject\AbstractValueObject;

final class Email extends AbstractValueObject
{
    protected function validate(mixed $value): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address');
        }
    }
}

// Usage
$email = new Email('john@example.com');
echo $email->value(); // john@example.com
```

### Using StringValueObject

StringValueObject provides built-in validation for string values:

```php
use Syeedalireza\DDDBundle\ValueObject\StringValueObject;

final class Username extends StringValueObject
{
    protected function minLength(): ?int
    {
        return 3;
    }

    protected function maxLength(): ?int
    {
        return 50;
    }

    protected function validate(mixed $value): void
    {
        parent::validate($value);

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $value)) {
            throw new \InvalidArgumentException('Username must contain only letters, numbers, and underscores');
        }
    }
}

// Usage
$username = new Username('john_doe');
echo $username->length(); // 8
echo $username->toLower(); // john_doe
```

### Using NumericValueObject

NumericValueObject provides validation for numeric values:

```php
use Syeedalireza\DDDBundle\ValueObject\NumericValueObject;

final class Age extends NumericValueObject
{
    protected function min(): int|float|null
    {
        return 0;
    }

    protected function max(): int|float|null
    {
        return 150;
    }
}

// Usage
$age = new Age(25);
if ($age->isPositive()) {
    echo "Valid age: " . $age->value();
}
```

## Best Practices

### 1. Make Value Objects Final

```php
final class Money extends NumericValueObject
{
    // ...
}
```

### 2. Add Domain-Specific Methods

```php
final class Money extends NumericValueObject
{
    private string $currency;

    public function __construct(float $amount, string $currency = 'USD')
    {
        $this->currency = $currency;
        parent::__construct($amount);
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function add(Money $other): self
    {
        if ($this->currency !== $other->currency) {
            throw new \InvalidArgumentException('Cannot add different currencies');
        }

        return new self($this->value + $other->value(), $this->currency);
    }
}
```

### 3. Use Factory Methods for Complex Creation

```php
final class DateRange extends AbstractValueObject
{
    private \DateTimeImmutable $start;
    private \DateTimeImmutable $end;

    public static function fromStrings(string $start, string $end): self
    {
        return new self([
            'start' => new \DateTimeImmutable($start),
            'end' => new \DateTimeImmutable($end),
        ]);
    }

    public static function thisWeek(): self
    {
        return new self([
            'start' => new \DateTimeImmutable('monday this week'),
            'end' => new \DateTimeImmutable('sunday this week'),
        ]);
    }
}
```

## Testing Value Objects

```php
use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function testValidEmail(): void
    {
        $email = new Email('test@example.com');
        $this->assertEquals('test@example.com', $email->value());
    }

    public function testInvalidEmailThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Email('invalid-email');
    }

    public function testEqualityComparison(): void
    {
        $email1 = new Email('test@example.com');
        $email2 = new Email('test@example.com');
        
        $this->assertTrue($email1->equals($email2));
    }
}
```

## Common Value Object Examples

### Email Address
```php
final class EmailAddress extends StringValueObject
{
    protected function validate(mixed $value): void
    {
        parent::validate($value);
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email format');
        }
    }
}
```

### URL
```php
final class Url extends StringValueObject
{
    protected function validate(mixed $value): void
    {
        parent::validate($value);
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException('Invalid URL format');
        }
    }
}
```

### Percentage
```php
final class Percentage extends NumericValueObject
{
    protected function min(): int|float|null
    {
        return 0;
    }

    protected function max(): int|float|null
    {
        return 100;
    }
}
```
