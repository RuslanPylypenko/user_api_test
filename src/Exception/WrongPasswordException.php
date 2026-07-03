<?php

namespace App\Exception;

use RuntimeException;

final class WrongPasswordException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Wrong password.');
    }
}
