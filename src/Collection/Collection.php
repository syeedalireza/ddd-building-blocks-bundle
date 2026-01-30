<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Collection;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use Traversable;

/**
 * Domain-specific collection.
 *
 * Provides type-safe collection operations for domain objects.
 *
 * @template T
 *
 * @implements IteratorAggregate<int, T>
 */
class Collection implements IteratorAggregate, Countable
{
    /**
     * @param array<T> $items
     */
    public function __construct(
        private array $items = [],
    ) {
    }

    /**
     * Adds an item to the collection.
     *
     * @param T $item
     */
    public function add(mixed $item): void
    {
        $this->items[] = $item;
    }

    /**
     * Removes an item from the collection.
     *
     * @param T $item
     */
    public function remove(mixed $item): void
    {
        $key = \array_search($item, $this->items, true);

        if ($key !== false) {
            unset($this->items[$key]);
            $this->items = \array_values($this->items);
        }
    }

    /**
     * Checks if the collection contains an item.
     *
     * @param T $item
     */
    public function contains(mixed $item): bool
    {
        return \in_array($item, $this->items, true);
    }

    /**
     * Gets all items as an array.
     *
     * @return array<T>
     */
    public function toArray(): array
    {
        return $this->items;
    }

    /**
     * Checks if the collection is empty.
     */
    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    /**
     * Clears all items from the collection.
     */
    public function clear(): void
    {
        $this->items = [];
    }

    /**
     * Filters the collection using a callback.
     *
     * @param callable(T): bool $callback
     *
     * @return static<T>
     */
    public function filter(callable $callback): static
    {
        return new static(\array_filter($this->items, $callback));
    }

    /**
     * Maps the collection using a callback.
     *
     * @template U
     *
     * @param callable(T): U $callback
     *
     * @return Collection<U>
     */
    public function map(callable $callback): self
    {
        return new self(\array_map($callback, $this->items));
    }

    /**
     * Gets the first item in the collection.
     *
     * @return T|null
     */
    public function first(): mixed
    {
        return $this->items[0] ?? null;
    }

    /**
     * Gets the last item in the collection.
     *
     * @return T|null
     */
    public function last(): mixed
    {
        $count = $this->count();

        return $count > 0 ? $this->items[$count - 1] : null;
    }

    /**
     * {@inheritdoc}
     */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    /**
     * {@inheritdoc}
     */
    public function count(): int
    {
        return \count($this->items);
    }

    /**
     * Creates a collection from an array.
     *
     * @param array<T> $items
     *
     * @return static<T>
     */
    public static function fromArray(array $items): static
    {
        return new static($items);
    }
}
