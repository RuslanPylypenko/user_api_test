<?php

namespace App\Tests\Unit\Entity;

use App\Enum\UserRole;
use App\Tests\Unit\Entity\Builder\UserBuilder;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ChangeRoleTest extends TestCase
{
    #[Test]
    #[DataProvider('worksProvider')]
    public function testItWorks(UserRole $currentRole, UserRole $newRole): void
    {
        $user = (new UserBuilder())->withRole($currentRole)->build();

        $user->changeRole($newRole);

        self::assertSame($newRole, $user->getRole());
    }

    /** @return mixed[] */
    public static function worksProvider(): iterable
    {
        yield 'user to root' => [UserRole::USER, UserRole::ROOT];
        yield 'root to user' => [UserRole::ROOT, UserRole::USER];
    }
}
