<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Tests\Unit\ValueObject;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Syeedalireza\DDDBundle\ValueObject\NumericValueObject;

final class NumericValueObjectTest extends TestCase
{
    public function testIntegerValueObjectCreation(): void
    {
        $vo = new class(42) extends NumericValueObject {
        };

        $this->assertSame(42, $vo->value());
    }

    public function testFloatValueObjectCreation(): void
    {
        $vo = new class(3.14) extends NumericValueObject {
        };

        $this->assertSame(3.14, $vo->value());
    }

    public function testNonNumericValueThrowsException(): void
    {
        $this->expectException(\TypeError::class);

        new class('not a number') extends NumericValueObject {
        };
    }

    public function testMinValueValidation(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('must be at least 10');

        new class(5) extends NumericValueObject {
            protected function min(): int|float|null
            {
                return 10;
            }
        };
    }

    public function testMaxValueValidation(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('must be at most 100');

        new class(150) extends NumericValueObject {
            protected function max(): int|float|null
            {
                return 100;
            }
        };
    }

    public function testIsPositive(): void
    {
        $positive = new class(5) extends NumericValueObject {
        };
        $negative = new class(-5) extends NumericValueObject {
        };
        $zero = new class(0) extends NumericValueObject {
        };

        $this->assertTrue($positive->isPositive());
        $this->assertFalse($negative->isPositive());
        $this->assertFalse($zero->isPositive());
    }

    public function testIsNegative(): void
    {
        $positive = new class(5) extends NumericValueObject {
        };
        $negative = new class(-5) extends NumericValueObject {
        };
        $zero = new class(0) extends NumericValueObject {
        };

        $this->assertFalse($positive->isNegative());
        $this->assertTrue($negative->isNegative());
        $this->assertFalse($zero->isNegative());
    }

    public function testIsZero(): void
    {
        $positive = new class(5) extends NumericValueObject {
        };
        $zero = new class(0) extends NumericValueObject {
        };
        $floatZero = new class(0.0) extends NumericValueObject {
        };

        $this->assertFalse($positive->isZero());
        $this->assertTrue($zero->isZero());
        $this->assertTrue($floatZero->isZero());
    }

    public function testAbs(): void
    {
        $negative = new class(-5) extends NumericValueObject {
        };

        $this->assertSame(5, $negative->abs());
    }

    public function testCompareTo(): void
    {
        $small = new class(5) extends NumericValueObject {
        };
        $large = new class(10) extends NumericValueObject {
        };
        $equal = new class(5) extends NumericValueObject {
        };

        $this->assertSame(-1, $small->compareTo($large));
        $this->assertSame(1, $large->compareTo($small));
        $this->assertSame(0, $small->compareTo($equal));
    }
}
