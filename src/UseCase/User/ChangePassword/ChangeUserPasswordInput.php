<?php

namespace App\UseCase\User\ChangePassword;

final readonly class ChangeUserPasswordInput
{
    public function __construct(
        public int $userId,
        public string $currentPassword,
        public string $newPassword,
        public string $confirmation,
    ) {
    }
}
