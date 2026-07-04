<?php

namespace App\Tests\Unit\Entity;

use App\Exception\User\PasswordConfirmationDoesNotMatchException;
use App\Exception\User\WrongPasswordException;
use App\Tests\Unit\Stub\PasswordHasherStub;
use App\Tests\Unit\Entity\Builder\UserBuilder;
use App\ValueObject\UserPassword;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ChangePasswordTest extends TestCase
{
    #[Test]
    public function testItWorks(): void
    {
        $builder = new UserBuilder();
        $hasher = $builder->getHasher();
        $user = $builder->build();
        $oldHash = $user->getPasswordHash();

        $user->changePassword($hasher, 'secret1', 'new-password', 'new-password');

        self::assertNotSame($oldHash, $user->getPasswordHash());
        self::assertSame(PasswordHasherStub::NEW_PASSWORD_HASH, $user->getPasswordHash());

        UserPassword::fromHash($hasher, $user->getPasswordHash())->verify('new-password');
    }

    #[Test]
    #[DataProvider('failsProvider')]
    public function testItFailure(
        string $currentPassword,
        string $newPassword,
        string $confirmation,
        string $exceptionClass
    ): void
    {
        $builder = new UserBuilder();
        $hasher = $builder->getHasher();
        $user = $builder->build();
        $oldHash = $user->getPasswordHash();

        $this->expectException($exceptionClass);

        try {
            $user->changePassword($hasher, $currentPassword, $newPassword, $confirmation);
        } finally {
            self::assertSame($oldHash, $user->getPasswordHash());
        }
    }

    /** @return mixed[] */
    public static function failsProvider(): iterable
    {
        yield 'wrong current password' => [
            'wrong-password',
            'new-password',
            'new-password',
            WrongPasswordException::class,
        ];

        yield 'confirmation mismatch' => [
            'secret1',
            'new-password',
            'another-password',
            PasswordConfirmationDoesNotMatchException::class,
        ];
    }
}
