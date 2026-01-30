<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Tests\Unit\ValueObject;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Syeedalireza\DDDBundle\ValueObject\StringValueObject;

final class StringValueObjectTest extends TestCase
{
    public function testStringValueObjectCreation(): void
    {
        $vo = new class('test') extends StringValueObject {
        };

        $this->assertSame('test', $vo->value());
    }

    public function testNonStringValueThrowsException(): void
    {
        $this->expectException(\TypeError::class);

        new class(123) extends StringValueObject {
        };
    }

    public function testEmptyStringThrowsExceptionByDefault(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new class('') extends StringValueObject {
        };
    }

    public function testEmptyStringAllowedWhenConfigured(): void
    {
        $vo = new class('') extends StringValueObject {
            protected function allowEmpty(): bool
            {
                return true;
            }
        };

        $this->assertSame('', $vo->value());
        $this->assertTrue($vo->isEmpty());
    }

    public function testMinLengthValidation(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('must be at least 5 characters long');

        new class('abc') extends StringValueObject {
            protected function minLength(): ?int
            {
                return 5;
            }
        };
    }

    public function testMaxLengthValidation(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('must be at most 3 characters long');

        new class('abcdef') extends StringValueObject {
            protected function maxLength(): ?int
            {
                return 3;
            }
        };
    }

    public function testLengthMethod(): void
    {
        $vo = new class('test') extends StringValueObject {
        };

        $this->assertSame(4, $vo->length());
    }

    public function testToUpperMethod(): void
    {
        $vo = new class('test') extends StringValueObject {
        };

        $this->assertSame('TEST', $vo->toUpper());
    }

    public function testToLowerMethod(): void
    {
        $vo = new class('TEST') extends StringValueObject {
        };

        $this->assertSame('test', $vo->toLower());
    }

    public function testTrimMethod(): void
    {
        $vo = new class('  test  ') extends StringValueObject {
            protected function allowEmpty(): bool
            {
                return true;
            }
        };

        $this->assertSame('test', $vo->trim());
    }
}
