# Aggregates and Entities

## What is an Aggregate?

An **Aggregate** is a cluster of domain objects that can be treated as a single unit. An aggregate will have one of its component objects be the **Aggregate Root**. Any references from outside the aggregate should only go to the aggregate root. The root can thus ensure the integrity of the aggregate as a whole.

## Aggregate Root

### Creating an Aggregate Root

```php
use Syeedalireza\DDDBundle\Aggregate\AggregateRoot;
use Syeedalireza\DDDBundle\Aggregate\EntityId;

final class Order extends AggregateRoot
{
    private OrderId $id;
    private CustomerId $customerId;
    private OrderStatus $status;
    private array $items = [];
    private Money $total;

    public function __construct(OrderId $id, CustomerId $customerId)
    {
        $this->id = $id;
        $this->customerId = $customerId;
        $this->status = OrderStatus::PENDING;
        $this->total = Money::zero();
        
        $this->recordEvent(new OrderCreated($id, $customerId));
    }

    public function getId(): EntityId
    {
        return $this->id;
    }

    public function addItem(Product $product, Quantity $quantity): void
    {
        $item = new OrderItem($product, $quantity);
        $this->items[] = $item;
        $this->total = $this->total->add($item->getTotal());
        
        $this->recordEvent(new OrderItemAdded($this->id, $item));
    }

    public function confirm(): void
    {
        if ($this->status !== OrderStatus::PENDING) {
            throw new \DomainException('Only pending orders can be confirmed');
        }

        $this->status = OrderStatus::CONFIRMED;
        $this->recordEvent(new OrderConfirmed($this->id));
    }
}
```

### Entity ID

Every aggregate must have a unique identifier:

```php
use Syeedalireza\DDDBundle\Aggregate\EntityId;

final class OrderId extends EntityId
{
    public static function generate(): static
    {
        return parent::generate();
    }
}

// Usage
$orderId = OrderId::generate();
// or
$orderId = OrderId::fromString('550e8400-e29b-41d4-a716-446655440000');
```

## Domain Events

Aggregates record domain events to track important state changes:

```php
use Syeedalireza\DDDBundle\DomainEvent\DomainEvent;

final class OrderCreated extends DomainEvent
{
    public function __construct(
        private readonly OrderId $orderId,
        private readonly CustomerId $customerId,
    ) {
        parent::__construct();
    }

    public function getOrderId(): OrderId
    {
        return $this->orderId;
    }

    public function getCustomerId(): CustomerId
    {
        return $this->customerId;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'order_id' => $this->orderId->value(),
            'customer_id' => $this->customerId->value(),
        ]);
    }
}
```

### Recording and Publishing Events

```php
// Inside aggregate
$this->recordEvent(new OrderCreated($this->id, $customerId));

// In your application service
$order = new Order($orderId, $customerId);
$order->addItem($product, $quantity);

// Pull and publish events
$events = $order->pullRecordedEvents();
foreach ($events as $event) {
    $eventDispatcher->dispatch($event);
}

// Or use the event dispatcher directly
$eventDispatcher->dispatchMultiple($order->pullRecordedEvents());
```

## Best Practices

### 1. Enforce Invariants

Always validate business rules in the aggregate:

```php
public function changePrice(Money $newPrice): void
{
    if ($this->status === OrderStatus::SHIPPED) {
        throw new \DomainException('Cannot change price of shipped order');
    }

    if ($newPrice->isNegative()) {
        throw new \DomainException('Price cannot be negative');
    }

    $this->price = $newPrice;
    $this->recordEvent(new OrderPriceChanged($this->id, $newPrice));
}
```

### 2. Keep Aggregates Small

Don't create large aggregates with many entities. If you need to reference another aggregate, use its ID:

```php
// Good
private CustomerId $customerId;

// Bad - don't embed whole aggregates
private Customer $customer;
```

### 3. Use Factory Methods

```php
final class Order extends AggregateRoot
{
    public static function create(CustomerId $customerId): self
    {
        return new self(OrderId::generate(), $customerId);
    }

    public static function fromHistory(OrderId $id, array $events): self
    {
        $order = new self($id, $events[0]->getCustomerId());
        
        foreach (array_slice($events, 1) as $event) {
            $order->apply($event);
        }

        return $order;
    }
}
```

### 4. Separate Commands from Queries

```php
// Command - modifies state
public function confirm(): void
{
    // ...
}

// Query - doesn't modify state
public function getTotal(): Money
{
    return $this->total;
}
```

## Complete Example

```php
use Syeedalireza\DDDBundle\Aggregate\AggregateRoot;
use Syeedalireza\DDDBundle\Aggregate\EntityId;

final class BankAccount extends AggregateRoot
{
    private AccountId $id;
    private Money $balance;
    private bool $isLocked = false;

    public function __construct(AccountId $id, Money $initialDeposit)
    {
        if ($initialDeposit->isNegative()) {
            throw new \DomainException('Initial deposit must be positive');
        }

        $this->id = $id;
        $this->balance = $initialDeposit;

        $this->recordEvent(new AccountOpened($id, $initialDeposit));
    }

    public function getId(): EntityId
    {
        return $this->id;
    }

    public function deposit(Money $amount): void
    {
        $this->ensureNotLocked();

        if ($amount->isNegative() || $amount->isZero()) {
            throw new \DomainException('Deposit amount must be positive');
        }

        $this->balance = $this->balance->add($amount);
        $this->recordEvent(new MoneyDeposited($this->id, $amount, $this->balance));
    }

    public function withdraw(Money $amount): void
    {
        $this->ensureNotLocked();

        if ($amount->isNegative() || $amount->isZero()) {
            throw new \DomainException('Withdrawal amount must be positive');
        }

        $newBalance = $this->balance->subtract($amount);
        
        if ($newBalance->isNegative()) {
            throw new \DomainException('Insufficient funds');
        }

        $this->balance = $newBalance;
        $this->recordEvent(new MoneyWithdrawn($this->id, $amount, $this->balance));
    }

    public function lock(): void
    {
        if ($this->isLocked) {
            throw new \DomainException('Account is already locked');
        }

        $this->isLocked = true;
        $this->recordEvent(new AccountLocked($this->id));
    }

    private function ensureNotLocked(): void
    {
        if ($this->isLocked) {
            throw new \DomainException('Account is locked');
        }
    }

    public function getBalance(): Money
    {
        return $this->balance;
    }
}
```

## Testing Aggregates

```php
use PHPUnit\Framework\TestCase;

class BankAccountTest extends TestCase
{
    public function testNewAccountHasInitialBalance(): void
    {
        $account = new BankAccount(
            AccountId::generate(),
            Money::fromAmount(100)
        );

        $this->assertEquals(100, $account->getBalance()->value());
        $this->assertTrue($account->hasRecordedEvents());
    }

    public function testCannotWithdrawMoreThanBalance(): void
    {
        $account = new BankAccount(
            AccountId::generate(),
            Money::fromAmount(100)
        );

        $this->expectException(\DomainException::class);
        $account->withdraw(Money::fromAmount(200));
    }

    public function testEventsAreRecorded(): void
    {
        $account = new BankAccount(
            AccountId::generate(),
            Money::fromAmount(100)
        );

        $account->deposit(Money::fromAmount(50));
        $account->withdraw(Money::fromAmount(25));

        $events = $account->getRecordedEvents();
        $this->assertCount(3, $events); // Opened, Deposited, Withdrawn
    }
}
```
