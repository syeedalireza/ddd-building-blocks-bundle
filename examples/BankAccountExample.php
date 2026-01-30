<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Syeedalireza\DDDBundle\Aggregate\AggregateRoot;
use Syeedalireza\DDDBundle\Aggregate\EntityId;
use Syeedalireza\DDDBundle\DomainEvent\DomainEvent;
use Syeedalireza\DDDBundle\ValueObject\NumericValueObject;

// Value Objects
final class Money extends NumericValueObject
{
    protected function min(): int|float|null
    {
        return 0;
    }

    public static function fromAmount(float $amount): self
    {
        return new self($amount);
    }

    public static function zero(): self
    {
        return new self(0);
    }

    public function add(Money $other): self
    {
        return new self($this->value + $other->value());
    }

    public function subtract(Money $other): self
    {
        return new self($this->value - $other->value());
    }
}

final class AccountId extends EntityId
{
}

// Domain Events
final class AccountOpened extends DomainEvent
{
    public function __construct(
        public readonly AccountId $accountId,
        public readonly Money $initialDeposit,
    ) {
        parent::__construct();
    }
}

final class MoneyDeposited extends DomainEvent
{
    public function __construct(
        public readonly AccountId $accountId,
        public readonly Money $amount,
        public readonly Money $newBalance,
    ) {
        parent::__construct();
    }
}

final class MoneyWithdrawn extends DomainEvent
{
    public function __construct(
        public readonly AccountId $accountId,
        public readonly Money $amount,
        public readonly Money $newBalance,
    ) {
        parent::__construct();
    }
}

// Aggregate Root
final class BankAccount extends AggregateRoot
{
    private Money $balance;

    public function __construct(
        private readonly AccountId $id,
        Money $initialDeposit,
    ) {
        $this->balance = $initialDeposit;
        $this->recordEvent(new AccountOpened($id, $initialDeposit));
    }

    public function getId(): EntityId
    {
        return $this->id;
    }

    public function deposit(Money $amount): void
    {
        if ($amount->isNegative() || $amount->isZero()) {
            throw new \DomainException('Deposit amount must be positive');
        }

        $this->balance = $this->balance->add($amount);
        $this->recordEvent(new MoneyDeposited($this->id, $amount, $this->balance));
    }

    public function withdraw(Money $amount): void
    {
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

    public function getBalance(): Money
    {
        return $this->balance;
    }
}

// Usage Example
echo "=== Bank Account DDD Example ===\n\n";

// Create a new account
$accountId = AccountId::generate();
$account = new BankAccount($accountId, Money::fromAmount(1000));

echo "Account created with ID: {$accountId}\n";
echo "Initial balance: \${$account->getBalance()->value()}\n\n";

// Deposit money
$account->deposit(Money::fromAmount(500));
echo "Deposited: \$500\n";
echo "New balance: \${$account->getBalance()->value()}\n\n";

// Withdraw money
$account->withdraw(Money::fromAmount(200));
echo "Withdrew: \$200\n";
echo "New balance: \${$account->getBalance()->value()}\n\n";

// Show recorded domain events
$events = $account->getRecordedEvents();
echo "Domain Events Recorded ({$account->countRecordedEvents()}):\n";
foreach ($events as $index => $event) {
    echo sprintf(
        "%d. %s (occurred at %s)\n",
        $index + 1,
        $event->getEventName(),
        $event->getOccurredOn()->format('Y-m-d H:i:s'),
    );
}

echo "\n✅ Example completed successfully!\n";
