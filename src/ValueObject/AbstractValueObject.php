<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\ValueObject;

use InvalidArgumentException;

/**
 * Abstract base class for Value Objects.
 *
 * Value Objects are immutable objects that are defined by their attributes rather than a unique identity.
 * They implement equality based on their values and enforce validation rules.
 *
 * @template T
 */
abstract class AbstractValueObject
{
    /**
     * Creates a new Value Object instance.
     *
     * @param T $value The value to wrap
     *
     * @throws InvalidArgumentException If the value is invalid
     */
    public function __construct(
        protected readonly mixed $value,
    ) {
        $this->validate($value);
    }

    /**
     * Gets the wrapped value.
     *
     * @return T
     */
    public function value(): mixed
    {
        return $this->value;
    }

    /**
     * Checks equality with another Value Object.
     *
     * Two Value Objects are considered equal if they are of the same class
     * and have the same value.
     *
     * @param AbstractValueObject<T> $other
     */
    public function equals(self $other): bool
    {
        if (!$other instanceof static) {
            return false;
        }

        return $this->value === $other->value;
    }

    /**
     * Returns a string representation of the value.
     */
    public function __toString(): string
    {
        return (string) $this->value;
    }

    /**
     * Validates the value.
     *
     * Override this method to implement custom validation logic.
     * Throw InvalidArgumentException if the value is invalid.
     *
     * @param T $value
     *
     * @throws InvalidArgumentException
     */
    protected function validate(mixed $value): void
    {
        // Override in child classes
    }

    /**
     * Creates a Value Object from a primitive value.
     *
     * @param T $value
     *
     * @return static
     */
    public static function fromValue(mixed $value): static
    {
        return new static($value);
    }
}
