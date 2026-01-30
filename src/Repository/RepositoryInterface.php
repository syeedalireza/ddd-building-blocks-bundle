<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Repository;

use Syeedalireza\DDDBundle\Aggregate\AggregateRoot;
use Syeedalireza\DDDBundle\Aggregate\EntityId;

/**
 * Repository interface for Aggregate Roots.
 *
 * Repositories provide collection-like access to Aggregate Roots,
 * abstracting the underlying persistence mechanism.
 *
 * @template T of AggregateRoot
 */
interface RepositoryInterface
{
    /**
     * Finds an aggregate by its ID.
     *
     * @return T|null
     */
    public function find(EntityId $id): ?AggregateRoot;

    /**
     * Finds an aggregate by its ID or throws an exception.
     *
     * @return T
     *
     * @throws \RuntimeException If the aggregate is not found
     */
    public function findOrFail(EntityId $id): AggregateRoot;

    /**
     * Finds all aggregates.
     *
     * @return array<T>
     */
    public function findAll(): array;

    /**
     * Saves an aggregate.
     *
     * @param T $aggregate
     */
    public function save(AggregateRoot $aggregate): void;

    /**
     * Removes an aggregate.
     *
     * @param T $aggregate
     */
    public function remove(AggregateRoot $aggregate): void;

    /**
     * Checks if an aggregate with the given ID exists.
     */
    public function exists(EntityId $id): bool;

    /**
     * Counts the total number of aggregates.
     */
    public function count(): int;
}
