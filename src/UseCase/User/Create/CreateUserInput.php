<?php

namespace App\UseCase\User\Create;

use App\Enum\UserRole;

final readonly class CreateUserInput
{
    public function __construct(
        public string $login,
        public string $phone,
        public string $password,
        public string $confirmation,
        public UserRole $role = UserRole::USER,
    ) {
    }
}
