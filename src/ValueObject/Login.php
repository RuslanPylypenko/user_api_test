<?php

namespace App\ValueObject;

use App\Exception\User\InvalidLoginException;

final readonly class Login
{
    private const MAX_LENGTH = 8;

    private function __construct(private string $value)
    {
    }

    public static function create(string $value): self
    {
        $value = trim($value);

        if ('' === $value) {
            throw InvalidLoginException::empty();
        }

        if (self::MAX_LENGTH < mb_strlen($value)) {
            throw InvalidLoginException::tooLong(self::MAX_LENGTH);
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
