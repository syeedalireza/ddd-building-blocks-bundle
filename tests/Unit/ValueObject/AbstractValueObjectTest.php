<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Tests\Unit\ValueObject;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Syeedalireza\DDDBundle\ValueObject\AbstractValueObject;

final class AbstractValueObjectTest extends TestCase
{
    public function testValueObjectCreation(): void
    {
        $vo = new class('test') extends AbstractValueObject {
        };

        $this->assertSame('test', $vo->value());
    }

    public function testValueObjectEquality(): void
    {
        $class = new class('') extends AbstractValueObject {
        };
        
        $vo1 = $class::fromValue('test');
        $vo2 = $class::fromValue('test');

        $this->assertTrue($vo1->equals($vo2));
    }

    public function testValueObjectInequality(): void
    {
        $vo1 = new class('test1') extends AbstractValueObject {
        };
        $vo2 = new class('test2') extends AbstractValueObject {
        };

        $this->assertFalse($vo1->equals($vo2));
    }

    public function testValueObjectToString(): void
    {
        $vo = new class('test') extends AbstractValueObject {
        };

        $this->assertSame('test', (string) $vo);
    }

    public function testValueObjectFromValue(): void
    {
        $class = new class('') extends AbstractValueObject {
        };
        $vo = $class::fromValue('test');

        $this->assertSame('test', $vo->value());
    }

    public function testValueObjectValidation(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Value must be positive');

        new class(-5) extends AbstractValueObject {
            protected function validate(mixed $value): void
            {
                if ($value < 0) {
                    throw new InvalidArgumentException('Value must be positive');
                }
            }
        };
    }
}
