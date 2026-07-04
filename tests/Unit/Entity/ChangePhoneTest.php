<?php

namespace App\Tests\Unit\Entity;

use App\Exception\User\InvalidPhoneException;
use App\Tests\Unit\Entity\Builder\UserBuilder;
use App\ValueObject\Phone;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ChangePhoneTest extends TestCase
{
    #[Test]
    public function testItWorks(): void
    {
        $user = (new UserBuilder())->build();

        $user->changePhone(Phone::create('87 65-43-21'));

        self::assertSame('87654321', $user->getPhone()->value());
    }

    #[Test]
    #[DataProvider('failsProvider')]
    public function testItFailure(string $phone): void
    {
        $user = (new UserBuilder())->build();

        $this->expectException(InvalidPhoneException::class);

        $user->changePhone(Phone::create($phone));
    }

    /** @return mixed[] */
    public static function failsProvider(): iterable
    {
        yield 'less digits' => ['1234567'];
        yield 'more digits' => ['123456789'];
    }
}
