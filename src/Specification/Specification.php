<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Specification;

/**
 * Specification pattern interface.
 *
 * Specifications are used to encapsulate business rules and make them composable.
 * They can be combined using AND, OR, and NOT operations.
 *
 * @template T
 */
interface Specification
{
    /**
     * Checks if the candidate satisfies this specification.
     *
     * @param T $candidate
     */
    public function isSatisfiedBy(mixed $candidate): bool;

    /**
     * Creates a new specification that is the AND combination of this and another.
     *
     * @param Specification<T> $other
     *
     * @return Specification<T>
     */
    public function and(self $other): self;

    /**
     * Creates a new specification that is the OR combination of this and another.
     *
     * @param Specification<T> $other
     *
     * @return Specification<T>
     */
    public function or(self $other): self;

    /**
     * Creates a new specification that is the NOT of this specification.
     *
     * @return Specification<T>
     */
    public function not(): self;
}
