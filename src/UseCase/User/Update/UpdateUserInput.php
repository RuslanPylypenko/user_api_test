<?php

namespace App\UseCase\User\Update;

use App\Enum\UserRole;

final readonly class UpdateUserInput
{
    public function __construct(
        public int $userId,
        public string $login,
        public string $phone,
        public UserRole $role,
    ) {
    }
}
