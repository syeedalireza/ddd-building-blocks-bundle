<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Tests\Unit\Aggregate;

use PHPUnit\Framework\TestCase;
use Syeedalireza\DDDBundle\Aggregate\AggregateRoot;
use Syeedalireza\DDDBundle\Aggregate\EntityId;
use Syeedalireza\DDDBundle\DomainEvent\DomainEvent;

final class AggregateRootTest extends TestCase
{
    public function testRecordEvent(): void
    {
        $aggregate = $this->createTestAggregate();
        $event = $this->createTestEvent();

        $this->invokeMethod($aggregate, 'recordEvent', [$event]);

        $this->assertTrue($aggregate->hasRecordedEvents());
        $this->assertCount(1, $aggregate->getRecordedEvents());
    }

    public function testGetRecordedEvents(): void
    {
        $aggregate = $this->createTestAggregate();
        $event1 = $this->createTestEvent();
        $event2 = $this->createTestEvent();

        $this->invokeMethod($aggregate, 'recordEvent', [$event1]);
        $this->invokeMethod($aggregate, 'recordEvent', [$event2]);

        $events = $aggregate->getRecordedEvents();

        $this->assertCount(2, $events);
        $this->assertSame($event1, $events[0]);
        $this->assertSame($event2, $events[1]);
    }

    public function testClearRecordedEvents(): void
    {
        $aggregate = $this->createTestAggregate();
        $event = $this->createTestEvent();

        $this->invokeMethod($aggregate, 'recordEvent', [$event]);
        $this->assertTrue($aggregate->hasRecordedEvents());

        $aggregate->clearRecordedEvents();

        $this->assertFalse($aggregate->hasRecordedEvents());
        $this->assertEmpty($aggregate->getRecordedEvents());
    }

    public function testPullRecordedEvents(): void
    {
        $aggregate = $this->createTestAggregate();
        $event = $this->createTestEvent();

        $this->invokeMethod($aggregate, 'recordEvent', [$event]);

        $events = $aggregate->pullRecordedEvents();

        $this->assertCount(1, $events);
        $this->assertSame($event, $events[0]);
        $this->assertFalse($aggregate->hasRecordedEvents());
    }

    public function testCountRecordedEvents(): void
    {
        $aggregate = $this->createTestAggregate();

        $this->assertSame(0, $aggregate->countRecordedEvents());

        $this->invokeMethod($aggregate, 'recordEvent', [$this->createTestEvent()]);
        $this->assertSame(1, $aggregate->countRecordedEvents());

        $this->invokeMethod($aggregate, 'recordEvent', [$this->createTestEvent()]);
        $this->assertSame(2, $aggregate->countRecordedEvents());
    }

    private function createTestAggregate(): AggregateRoot
    {
        return new class extends AggregateRoot {
            private EntityId $id;

            public function __construct()
            {
                $this->id = EntityId::generate();
            }

            public function getId(): EntityId
            {
                return $this->id;
            }

            public function doSomething(): void
            {
                $event = new class extends DomainEvent {
                };
                $this->recordEvent($event);
            }
        };
    }

    private function createTestEvent(): DomainEvent
    {
        return new class extends DomainEvent {
        };
    }

    private function invokeMethod(object $object, string $methodName, array $parameters = []): mixed
    {
        $reflection = new \ReflectionClass($object);
        $method = $reflection->getMethod($methodName);

        return $method->invokeArgs($object, $parameters);
    }
}
