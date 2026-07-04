<?php

namespace App\UseCase\Auth\Login;

use App\Entity\User;

final readonly class LoginUserResult
{
    public function __construct(
        public User $user,
        public string $apiToken,
    ) {
    }
}
