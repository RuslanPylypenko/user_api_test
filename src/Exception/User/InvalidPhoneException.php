<?php

namespace App\Exception\User;

final class InvalidPhoneException extends InvalidValueObjectException
{
    public static function invalidLength(int $expectedLength): self
    {
        return new self(sprintf('Phone must contain exactly %d digits.', $expectedLength));
    }
}
