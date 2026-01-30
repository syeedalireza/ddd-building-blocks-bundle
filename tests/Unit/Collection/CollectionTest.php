<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Tests\Unit\Collection;

use PHPUnit\Framework\TestCase;
use Syeedalireza\DDDBundle\Collection\Collection;

final class CollectionTest extends TestCase
{
    public function testEmptyCollectionCreation(): void
    {
        $collection = new Collection();

        $this->assertTrue($collection->isEmpty());
        $this->assertCount(0, $collection);
    }

    public function testCollectionCreationWithItems(): void
    {
        $collection = new Collection([1, 2, 3]);

        $this->assertFalse($collection->isEmpty());
        $this->assertCount(3, $collection);
    }

    public function testAddItem(): void
    {
        $collection = new Collection();
        $collection->add(1);
        $collection->add(2);

        $this->assertCount(2, $collection);
        $this->assertTrue($collection->contains(1));
        $this->assertTrue($collection->contains(2));
    }

    public function testRemoveItem(): void
    {
        $collection = new Collection([1, 2, 3]);
        $collection->remove(2);

        $this->assertCount(2, $collection);
        $this->assertTrue($collection->contains(1));
        $this->assertFalse($collection->contains(2));
        $this->assertTrue($collection->contains(3));
    }

    public function testContains(): void
    {
        $collection = new Collection([1, 2, 3]);

        $this->assertTrue($collection->contains(2));
        $this->assertFalse($collection->contains(5));
    }

    public function testToArray(): void
    {
        $items = [1, 2, 3];
        $collection = new Collection($items);

        $this->assertSame($items, $collection->toArray());
    }

    public function testClear(): void
    {
        $collection = new Collection([1, 2, 3]);
        $collection->clear();

        $this->assertTrue($collection->isEmpty());
        $this->assertCount(0, $collection);
    }

    public function testFilter(): void
    {
        $collection = new Collection([1, 2, 3, 4, 5]);
        $filtered = $collection->filter(fn ($item) => $item > 2);

        $this->assertCount(3, $filtered);
        $this->assertEquals([3, 4, 5], \array_values($filtered->toArray()));
    }

    public function testMap(): void
    {
        $collection = new Collection([1, 2, 3]);
        $mapped = $collection->map(fn ($item) => $item * 2);

        $this->assertCount(3, $mapped);
        $this->assertEquals([2, 4, 6], $mapped->toArray());
    }

    public function testFirst(): void
    {
        $collection = new Collection([1, 2, 3]);

        $this->assertSame(1, $collection->first());
    }

    public function testFirstOnEmptyCollection(): void
    {
        $collection = new Collection();

        $this->assertNull($collection->first());
    }

    public function testLast(): void
    {
        $collection = new Collection([1, 2, 3]);

        $this->assertSame(3, $collection->last());
    }

    public function testLastOnEmptyCollection(): void
    {
        $collection = new Collection();

        $this->assertNull($collection->last());
    }

    public function testIteration(): void
    {
        $items = [1, 2, 3];
        $collection = new Collection($items);

        $result = [];
        foreach ($collection as $item) {
            $result[] = $item;
        }

        $this->assertSame($items, $result);
    }

    public function testFromArray(): void
    {
        $items = [1, 2, 3];
        $collection = Collection::fromArray($items);

        $this->assertInstanceOf(Collection::class, $collection);
        $this->assertSame($items, $collection->toArray());
    }

    public function testRemoveReindexesArray(): void
    {
        $collection = new Collection(['a', 'b', 'c']);
        $collection->remove('b');

        $array = $collection->toArray();

        $this->assertSame(['a', 'c'], $array);
        $this->assertSame('a', $array[0]);
        $this->assertSame('c', $array[1]);
    }
}
