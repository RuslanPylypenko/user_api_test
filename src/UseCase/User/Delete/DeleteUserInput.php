<?php

namespace App\UseCase\User\Delete;

final readonly class DeleteUserInput
{
    public function __construct(
        public int $userId,
    ) {
    }
}
