<?php

declare(strict_types=1);

namespace Syeedalireza\DDDBundle\Tests\Unit\Aggregate;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Syeedalireza\DDDBundle\Aggregate\EntityId;
use Symfony\Component\Uid\Uuid;

final class EntityIdTest extends TestCase
{
    public function testGenerateCreatesValidUuid(): void
    {
        $id = EntityId::generate();

        $this->assertTrue(Uuid::isValid($id->value()));
    }

    public function testFromStringCreatesEntityId(): void
    {
        $uuid = Uuid::v4()->toRfc4122();
        $id = EntityId::fromString($uuid);

        $this->assertSame($uuid, $id->value());
    }

    public function testInvalidUuidThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid UUID format');

        EntityId::fromString('not-a-uuid');
    }

    public function testToUuidReturnsSymfonyUuid(): void
    {
        $uuid = Uuid::v4()->toRfc4122();
        $id = EntityId::fromString($uuid);

        $this->assertInstanceOf(Uuid::class, $id->toUuid());
        $this->assertSame($uuid, $id->toUuid()->toRfc4122());
    }

    public function testEntityIdEquality(): void
    {
        $uuid = Uuid::v4()->toRfc4122();
        $id1 = EntityId::fromString($uuid);
        $id2 = EntityId::fromString($uuid);

        $this->assertTrue($id1->equals($id2));
    }

    public function testEntityIdInequality(): void
    {
        $id1 = EntityId::generate();
        $id2 = EntityId::generate();

        $this->assertFalse($id1->equals($id2));
    }

    public function testEntityIdToString(): void
    {
        $uuid = Uuid::v4()->toRfc4122();
        $id = EntityId::fromString($uuid);

        $this->assertSame($uuid, (string) $id);
    }
}
