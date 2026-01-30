<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Aggregate;

use InvalidArgumentException;
use Syeedalireza\DDDBundle\ValueObject\AbstractValueObject;
use Symfony\Component\Uid\Uuid;

/**
 * Base class for Entity identifiers.
 *
 * Provides UUID-based identification with type safety.
 *
 * @template-extends AbstractValueObject<string>
 */
class EntityId extends AbstractValueObject
{
    /**
     * @param string $value The UUID string
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        string $value,
    ) {
        parent::__construct($value);
    }

    /**
     * {@inheritdoc}
     */
    protected function validate(mixed $value): void
    {
        if (!\is_string($value)) {
            throw new InvalidArgumentException('Entity ID must be a string');
        }

        if (!Uuid::isValid($value)) {
            throw new InvalidArgumentException(\sprintf(
                'Invalid UUID format: %s',
                $value,
            ));
        }
    }

    /**
     * Creates a new random Entity ID.
     */
    public static function generate(): static
    {
        return new static(Uuid::v4()->toRfc4122());
    }

    /**
     * Creates an Entity ID from a UUID string.
     */
    public static function fromString(string $uuid): static
    {
        return new static($uuid);
    }

    /**
     * Gets the UUID as a Symfony UID object.
     */
    public function toUuid(): Uuid
    {
        return Uuid::fromString($this->value);
    }
}
