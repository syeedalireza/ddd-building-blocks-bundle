<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Tests\Unit\DomainEvent;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Syeedalireza\DDDBundle\DomainEvent\DomainEvent;
use Symfony\Component\Uid\Uuid;

final class DomainEventTest extends TestCase
{
    public function testEventCreation(): void
    {
        $event = new class extends DomainEvent {
        };

        $this->assertTrue(Uuid::isValid($event->getEventId()));
        $this->assertInstanceOf(DateTimeImmutable::class, $event->getOccurredOn());
    }

    public function testEventIdIsUnique(): void
    {
        $event1 = new class extends DomainEvent {
        };
        $event2 = new class extends DomainEvent {
        };

        $this->assertNotSame($event1->getEventId(), $event2->getEventId());
    }

    public function testEventName(): void
    {
        $event = new class extends DomainEvent {
        };

        $eventName = $event->getEventName();

        // Event name should not be empty and should be a string
        $this->assertIsString($eventName);
        $this->assertNotEmpty($eventName);
    }

    public function testToArray(): void
    {
        $event = new class extends DomainEvent {
        };

        $array = $event->toArray();

        $this->assertArrayHasKey('event_id', $array);
        $this->assertArrayHasKey('event_name', $array);
        $this->assertArrayHasKey('occurred_on', $array);
        $this->assertTrue(Uuid::isValid($array['event_id']));
    }

    public function testOccurredOnIsImmutable(): void
    {
        $event = new class extends DomainEvent {
        };

        $occurredOn = $event->getOccurredOn();
        $modifiedDate = $occurredOn->modify('+1 day');

        $this->assertNotSame($occurredOn, $modifiedDate);
        $this->assertEquals($occurredOn, $event->getOccurredOn());
    }
}
