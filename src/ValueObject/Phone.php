<?php

namespace App\ValueObject;

use App\Exception\User\InvalidPhoneException;

final readonly class Phone
{
    private const LENGTH = 8;

    private function __construct(private string $value)
    {
    }

    public static function create(string $value): self
    {
        $value = preg_replace('/\D+/', '', $value) ?? '';

        if (self::LENGTH !== strlen($value)) {
            throw InvalidPhoneException::invalidLength(self::LENGTH);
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
