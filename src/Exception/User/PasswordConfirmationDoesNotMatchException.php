<?php

namespace App\Exception\User;

final class PasswordConfirmationDoesNotMatchException extends InvalidValueObjectException
{
    public function __construct()
    {
        parent::__construct('Password confirmation does not match.');
    }
}
