<?php

namespace App\Exception\User;

use App\Exception\DomainException;

final class UserNotFoundException extends DomainException
{
    public static function withId(int $id): self
    {
        return new self(sprintf('User with id "%d" was not found.', $id));
    }
}
