<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\DomainEvent;

use DateTimeImmutable;
use Symfony\Component\Uid\Uuid;

/**
 * Base class for Domain Events.
 *
 * Domain Events represent something that happened in the domain that domain experts care about.
 * They are immutable and always represent past occurrences.
 */
abstract class DomainEvent
{
    private readonly string $eventId;
    private readonly DateTimeImmutable $occurredOn;

    public function __construct()
    {
        $this->eventId = Uuid::v4()->toRfc4122();
        $this->occurredOn = new DateTimeImmutable();
    }

    /**
     * Gets the unique identifier of this event.
     */
    public function getEventId(): string
    {
        return $this->eventId;
    }

    /**
     * Gets the date and time when this event occurred.
     */
    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    /**
     * Gets the name of the event.
     *
     * By default, returns the short class name.
     */
    public function getEventName(): string
    {
        $className = static::class;
        $parts = \explode('\\', $className);

        return \end($parts);
    }

    /**
     * Converts the event to an array for serialization.
     *
     * Override this method to include event-specific data.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'event_id' => $this->eventId,
            'event_name' => $this->getEventName(),
            'occurred_on' => $this->occurredOn->format(DateTimeImmutable::ATOM),
        ];
    }

    /**
     * Creates an event from an array.
     *
     * Override this method to reconstruct event-specific data.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static();
    }
}
