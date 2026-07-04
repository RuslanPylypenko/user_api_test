<?php

namespace App\Exception\User;

final class InvalidPhoneException extends InvalidValueObjectException
{
    public static function empty(): self
    {
        return new self('Phone cannot be empty.');
    }

    public static function tooLong(int $maxLength): self
    {
        return new self(sprintf('Phone cannot contain more than %d digits.', $maxLength));
    }
}
