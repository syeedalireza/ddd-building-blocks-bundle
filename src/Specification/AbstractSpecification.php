<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Specification;

/**
 * Abstract base class for Specifications.
 *
 * Provides default implementations for composite specifications (AND, OR, NOT).
 *
 * @template T
 *
 * @implements Specification<T>
 */
abstract class AbstractSpecification implements Specification
{
    /**
     * {@inheritdoc}
     */
    abstract public function isSatisfiedBy(mixed $candidate): bool;

    /**
     * {@inheritdoc}
     */
    public function and(Specification $other): Specification
    {
        return new AndSpecification($this, $other);
    }

    /**
     * {@inheritdoc}
     */
    public function or(Specification $other): Specification
    {
        return new OrSpecification($this, $other);
    }

    /**
     * {@inheritdoc}
     */
    public function not(): Specification
    {
        return new NotSpecification($this);
    }
}
