<?php

namespace App\Http\Response\User;

use App\Entity\User;

final readonly class AuthenticatedUserResponseDTO
{
    private function __construct(
        private UserResponseDTO $user,
        private string $apiToken,
    ) {
    }

    public static function fromUser(User $user, string $apiToken): self
    {
        return new self(UserResponseDTO::fromUser($user), $apiToken);
    }

    /** @return array{id: int|null, login: string, phone: string, role: string, apiToken: string} */
    public function toArray(): array
    {
        return $this->user->toArray() + ['apiToken' => $this->apiToken];
    }
}
