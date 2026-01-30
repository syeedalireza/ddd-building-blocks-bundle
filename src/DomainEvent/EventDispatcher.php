<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\DomainEvent;

use Symfony\Component\EventDispatcher\EventDispatcherInterface;

/**
 * Domain Event Dispatcher.
 *
 * Wraps Symfony's EventDispatcher to provide domain-specific event dispatching.
 */
final class EventDispatcher
{
    public function __construct(
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {
    }

    /**
     * Dispatches a domain event.
     */
    public function dispatch(DomainEvent $event): void
    {
        $this->eventDispatcher->dispatch($event, $event->getEventName());
    }

    /**
     * Dispatches multiple domain events.
     *
     * @param array<DomainEvent> $events
     */
    public function dispatchMultiple(array $events): void
    {
        foreach ($events as $event) {
            $this->dispatch($event);
        }
    }
}
