<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Specification;

/**
 * NOT specification.
 *
 * Negates a specification with logical NOT.
 *
 * @template T
 *
 * @extends AbstractSpecification<T>
 */
final class NotSpecification extends AbstractSpecification
{
    /**
     * @param Specification<T> $specification
     */
    public function __construct(
        private readonly Specification $specification,
    ) {
    }

    /**
     * {@inheritdoc}
     */
    public function isSatisfiedBy(mixed $candidate): bool
    {
        return !$this->specification->isSatisfiedBy($candidate);
    }
}
