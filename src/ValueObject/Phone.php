<?php

namespace App\ValueObject;

use App\Exception\User\InvalidPhoneException;

final readonly class Phone
{
    private const MAX_LENGTH = 8;

    private function __construct(private string $value)
    {
    }

    public static function create(string $value): self
    {
        $value = preg_replace('/\D+/', '', $value) ?? '';

        if ('' === $value) {
            throw InvalidPhoneException::empty();
        }

        if (self::MAX_LENGTH < strlen($value)) {
            throw InvalidPhoneException::tooLong(self::MAX_LENGTH);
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
