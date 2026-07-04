<?php

namespace App\UseCase\User\Create;

use App\Entity\User;

final readonly class CreateUserResult
{
    public function __construct(
        public User $user,
    ) {
    }
}
