<?php

namespace App\Tests\Unit\Entity;

use App\Exception\User\InvalidLoginException;
use App\Tests\Unit\Entity\Builder\UserBuilder;
use App\ValueObject\Login;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ChangeLoginTest extends TestCase
{
    #[Test]
    public function testItWorks(): void
    {
        $user = (new UserBuilder())->build();

        $user->changeLogin(Login::create('new'));

        self::assertSame('new', $user->getLogin()->value());
    }

    #[Test]
    #[DataProvider('failsProvider')]
    public function testItFailure(string $login): void
    {
        $user = (new UserBuilder())->build();

        $this->expectException(InvalidLoginException::class);

        $user->changeLogin(Login::create($login));
    }

    /** @return mixed[] */
    public static function failsProvider(): iterable
    {
        yield 'empty' => ['   '];
        yield 'more characters' => ['longlogin'];
    }
}
