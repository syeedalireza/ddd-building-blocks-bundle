<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Tests\Unit\Specification;

use PHPUnit\Framework\TestCase;
use Syeedalireza\DDDBundle\Specification\AbstractSpecification;

final class SpecificationTest extends TestCase
{
    public function testIsSatisfiedBy(): void
    {
        $spec = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate > 5;
            }
        };

        $this->assertTrue($spec->isSatisfiedBy(10));
        $this->assertFalse($spec->isSatisfiedBy(3));
    }

    public function testAndSpecification(): void
    {
        $spec1 = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate > 5;
            }
        };

        $spec2 = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate < 15;
            }
        };

        $andSpec = $spec1->and($spec2);

        $this->assertTrue($andSpec->isSatisfiedBy(10));
        $this->assertFalse($andSpec->isSatisfiedBy(3));
        $this->assertFalse($andSpec->isSatisfiedBy(20));
    }

    public function testOrSpecification(): void
    {
        $spec1 = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate < 5;
            }
        };

        $spec2 = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate > 15;
            }
        };

        $orSpec = $spec1->or($spec2);

        $this->assertTrue($orSpec->isSatisfiedBy(3));
        $this->assertTrue($orSpec->isSatisfiedBy(20));
        $this->assertFalse($orSpec->isSatisfiedBy(10));
    }

    public function testNotSpecification(): void
    {
        $spec = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate > 5;
            }
        };

        $notSpec = $spec->not();

        $this->assertFalse($notSpec->isSatisfiedBy(10));
        $this->assertTrue($notSpec->isSatisfiedBy(3));
    }

    public function testComplexSpecification(): void
    {
        $greaterThan5 = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate > 5;
            }
        };

        $lessThan15 = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate < 15;
            }
        };

        $even = new class extends AbstractSpecification {
            public function isSatisfiedBy(mixed $candidate): bool
            {
                return $candidate % 2 === 0;
            }
        };

        // (> 5 AND < 15) OR even
        $complexSpec = $greaterThan5->and($lessThan15)->or($even);

        $this->assertTrue($complexSpec->isSatisfiedBy(10)); // > 5, < 15, even
        $this->assertTrue($complexSpec->isSatisfiedBy(8));  // > 5, < 15, even
        $this->assertTrue($complexSpec->isSatisfiedBy(7));  // > 5, < 15, not even
        $this->assertTrue($complexSpec->isSatisfiedBy(2));  // not > 5, even
        $this->assertFalse($complexSpec->isSatisfiedBy(3)); // not > 5, not even
        $this->assertFalse($complexSpec->isSatisfiedBy(17)); // > 15, not even
    }
}
