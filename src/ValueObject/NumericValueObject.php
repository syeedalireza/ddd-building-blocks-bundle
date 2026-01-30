<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\ValueObject;

use InvalidArgumentException;

/**
 * Base class for numeric Value Objects (int or float).
 *
 * Provides validation for numeric values with optional min/max constraints.
 *
 * @template-extends AbstractValueObject<int|float>
 */
abstract class NumericValueObject extends AbstractValueObject
{
    /**
     * @param int|float $value The numeric value
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        int|float $value,
    ) {
        parent::__construct($value);
    }

    /**
     * Gets the minimum allowed value.
     *
     * @return int|float|null Null means no minimum constraint
     */
    protected function min(): int|float|null
    {
        return null;
    }

    /**
     * Gets the maximum allowed value.
     *
     * @return int|float|null Null means no maximum constraint
     */
    protected function max(): int|float|null
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    protected function validate(mixed $value): void
    {
        if (!\is_int($value) && !\is_float($value)) {
            throw new InvalidArgumentException(\sprintf(
                'Expected numeric value, got %s',
                \get_debug_type($value),
            ));
        }

        if ($this->min() !== null && $value < $this->min()) {
            throw new InvalidArgumentException(\sprintf(
                '%s must be at least %s, got %s',
                static::class,
                $this->min(),
                $value,
            ));
        }

        if ($this->max() !== null && $value > $this->max()) {
            throw new InvalidArgumentException(\sprintf(
                '%s must be at most %s, got %s',
                static::class,
                $this->max(),
                $value,
            ));
        }
    }

    /**
     * Checks if the value is positive.
     */
    public function isPositive(): bool
    {
        return $this->value > 0;
    }

    /**
     * Checks if the value is negative.
     */
    public function isNegative(): bool
    {
        return $this->value < 0;
    }

    /**
     * Checks if the value is zero.
     */
    public function isZero(): bool
    {
        return $this->value === 0 || $this->value === 0.0;
    }

    /**
     * Returns the absolute value.
     *
     * @return int|float
     */
    public function abs(): int|float
    {
        return \abs($this->value);
    }

    /**
     * Compares with another numeric value object.
     *
     * @return int Returns -1 if less than, 0 if equal, 1 if greater than
     */
    public function compareTo(self $other): int
    {
        return $this->value <=> $other->value;
    }
}
