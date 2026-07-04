<?php

namespace App\Exception\User;

final class InvalidPasswordException extends InvalidValueObjectException
{
    public static function empty(): self
    {
        return new self('Password cannot be empty.');
    }

    public static function tooShort(int $minLength): self
    {
        return new self(sprintf('Password cannot be shorter than %d characters.', $minLength));
    }
}
