<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\ValueObject;

use InvalidArgumentException;

/**
 * Base class for string-based Value Objects.
 *
 * Provides validation for string values with optional min/max length constraints.
 *
 * @template-extends AbstractValueObject<string>
 */
abstract class StringValueObject extends AbstractValueObject
{
    /**
     * @param string $value The string value
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        string $value,
    ) {
        parent::__construct($value);
    }

    /**
     * Gets the minimum allowed length.
     *
     * @return int|null Null means no minimum constraint
     */
    protected function minLength(): ?int
    {
        return null;
    }

    /**
     * Gets the maximum allowed length.
     *
     * @return int|null Null means no maximum constraint
     */
    protected function maxLength(): ?int
    {
        return null;
    }

    /**
     * Checks if the string can be empty.
     */
    protected function allowEmpty(): bool
    {
        return false;
    }

    /**
     * {@inheritdoc}
     */
    protected function validate(mixed $value): void
    {
        if (!\is_string($value)) {
            throw new InvalidArgumentException(\sprintf(
                'Expected string value, got %s',
                \get_debug_type($value),
            ));
        }

        if (!$this->allowEmpty() && empty($value)) {
            throw new InvalidArgumentException(\sprintf(
                '%s cannot be empty',
                static::class,
            ));
        }

        $length = \mb_strlen($value);

        if ($this->minLength() !== null && $length < $this->minLength()) {
            throw new InvalidArgumentException(\sprintf(
                '%s must be at least %d characters long, got %d',
                static::class,
                $this->minLength(),
                $length,
            ));
        }

        if ($this->maxLength() !== null && $length > $this->maxLength()) {
            throw new InvalidArgumentException(\sprintf(
                '%s must be at most %d characters long, got %d',
                static::class,
                $this->maxLength(),
                $length,
            ));
        }
    }

    /**
     * Gets the length of the string.
     */
    public function length(): int
    {
        return \mb_strlen($this->value);
    }

    /**
     * Checks if the string is empty.
     */
    public function isEmpty(): bool
    {
        return empty($this->value);
    }

    /**
     * Converts the string to uppercase.
     */
    public function toUpper(): string
    {
        return \mb_strtoupper($this->value);
    }

    /**
     * Converts the string to lowercase.
     */
    public function toLower(): string
    {
        return \mb_strtolower($this->value);
    }

    /**
     * Trims whitespace from both ends.
     */
    public function trim(): string
    {
        return \trim($this->value);
    }
}
