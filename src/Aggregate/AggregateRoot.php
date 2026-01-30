<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Aggregate;

use Syeedalireza\DDDBundle\DomainEvent\DomainEvent;

/**
 * Base class for Aggregate Roots.
 *
 * An Aggregate Root is the entry point to an aggregate. It ensures consistency
 * and enforces business rules for all entities within the aggregate boundary.
 * It also tracks and manages domain events.
 */
abstract class AggregateRoot
{
    /**
     * @var array<DomainEvent>
     */
    private array $recordedEvents = [];

    /**
     * Gets the unique identifier of the aggregate.
     */
    abstract public function getId(): EntityId;

    /**
     * Records a domain event.
     *
     * Events are stored in memory and can be retrieved later for publishing.
     */
    protected function recordEvent(DomainEvent $event): void
    {
        $this->recordedEvents[] = $event;
    }

    /**
     * Gets all recorded domain events.
     *
     * @return array<DomainEvent>
     */
    public function getRecordedEvents(): array
    {
        return $this->recordedEvents;
    }

    /**
     * Clears all recorded domain events.
     *
     * This should be called after events have been published.
     */
    public function clearRecordedEvents(): void
    {
        $this->recordedEvents = [];
    }

    /**
     * Checks if there are any recorded events.
     */
    public function hasRecordedEvents(): bool
    {
        return !empty($this->recordedEvents);
    }

    /**
     * Gets the number of recorded events.
     */
    public function countRecordedEvents(): int
    {
        return \count($this->recordedEvents);
    }

    /**
     * Pulls all recorded events and clears them.
     *
     * This is useful when you want to get events and clear them in one operation.
     *
     * @return array<DomainEvent>
     */
    public function pullRecordedEvents(): array
    {
        $events = $this->recordedEvents;
        $this->clearRecordedEvents();

        return $events;
    }
}
