<?php

namespace App\Exception\User;

use App\Exception\DomainException;
use App\ValueObject\Login;

final class UserAlreadyExistsException extends DomainException
{
    public static function withLogin(Login $login): self
    {
        return new self(sprintf('User with login "%s" already exists.', $login->value()));
    }
}
