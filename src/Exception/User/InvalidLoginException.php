<?php

namespace App\Exception\User;

final class InvalidLoginException extends InvalidValueObjectException
{
    public static function empty(): self
    {
        return new self('Login cannot be empty.');
    }

    public static function tooLong(int $maxLength): self
    {
        return new self(sprintf('Login cannot be longer than %d characters.', $maxLength));
    }
}
