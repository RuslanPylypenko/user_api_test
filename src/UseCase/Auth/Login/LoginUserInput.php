<?php

namespace App\UseCase\Auth\Login;

final readonly class LoginUserInput
{
    public function __construct(
        public string $login,
        public string $password,
    ) {
    }
}
