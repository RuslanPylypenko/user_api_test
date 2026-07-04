<?php

namespace App\Exception\User;

final class InvalidLoginException extends InvalidValueObjectException
{
    public static function invalidLength(int $expectedLength): self
    {
        return new self(sprintf('Login must be exactly %d characters long.', $expectedLength));
    }
}
