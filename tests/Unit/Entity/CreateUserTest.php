<?php

namespace App\Tests\Unit\Entity;

use App\Enum\UserRole;
use App\Exception\User\InvalidLoginException;
use App\Exception\User\InvalidPasswordException;
use App\Exception\User\InvalidPhoneException;
use App\Exception\User\PasswordConfirmationDoesNotMatchException;
use App\Tests\Unit\Stub\PasswordHasherStub;
use App\Tests\Unit\Entity\Builder\UserBuilder;
use App\ValueObject\UserPassword;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CreateUserTest extends TestCase
{
    #[Test]
    public function testItWorks(): void
    {
        $builder = (new UserBuilder())
            ->withLogin('abcdefgh')
            ->withPhone('12345678')
            ->withRole(UserRole::ROOT);

        $user = $builder->build();

        self::assertSame('abcdefgh', $user->getLogin()->value());
        self::assertSame('12345678', $user->getPhone()->value());
        self::assertSame(UserRole::ROOT, $user->getRole());
        self::assertSame(PasswordHasherStub::SECRET1_HASH, $user->getPasswordHash());

        UserPassword::fromHash($builder->getHasher(), $user->getPasswordHash())->verify('secret1');
    }

    #[Test]
    public function testItFailsToReadIdBeforePersist(): void
    {
        $user = (new UserBuilder())->build();

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('User id is not initialized.');

        $user->getId();
    }

    #[Test]
    #[DataProvider('failsProvider')]
    public function testItFailure(UserBuilder $builder, string $exceptionClass): void
    {
        $this->expectException($exceptionClass);

        $builder->build();
    }

    /** @return mixed[] */
    public static function failsProvider(): iterable
    {
        yield 'short login' => [
            (new UserBuilder())->withLogin('short'),
            InvalidLoginException::class,
        ];

        yield 'long login' => [
            (new UserBuilder())->withLogin('longlogin'),
            InvalidLoginException::class,
        ];

        yield 'short phone' => [
            (new UserBuilder())->withPhone('123'),
            InvalidPhoneException::class,
        ];

        yield 'long phone' => [
            (new UserBuilder())->withPhone('123456789'),
            InvalidPhoneException::class,
        ];

        yield 'short password' => [
            (new UserBuilder())->withPassword('12345'),
            InvalidPasswordException::class,
        ];

        yield 'password confirmation mismatch' => [
            (new UserBuilder())
                ->withPassword('secret1')
                ->withConfirmation('secret2'),
            PasswordConfirmationDoesNotMatchException::class,
        ];
    }
}
