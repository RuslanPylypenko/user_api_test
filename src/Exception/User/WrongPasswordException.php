<?php

namespace App\Exception\User;

use App\Exception\DomainException;

final class WrongPasswordException extends DomainException
{
    public function __construct()
    {
        parent::__construct('Wrong password.');
    }
}
