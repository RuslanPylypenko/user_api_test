<?php

namespace App\ValueObject;

use App\Exception\User\InvalidLoginException;

final readonly class Login
{
    private const LENGTH = 8;

    private function __construct(private string $value)
    {
    }

    public static function create(string $value): self
    {
        $value = trim($value);

        if (self::LENGTH !== mb_strlen($value)) {
            throw InvalidLoginException::invalidLength(self::LENGTH);
        }

        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
