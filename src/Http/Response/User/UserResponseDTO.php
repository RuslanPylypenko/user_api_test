<?php

namespace App\Http\Response\User;

use App\Entity\User;

final readonly class UserResponseDTO
{
    private function __construct(
        private ?int $id,
        private string $login,
        private string $phone,
        private string $role,
    ) {
    }

    public static function fromUser(User $user): self
    {
        return new self(
            id: $user->getId(),
            login: $user->getLogin()->value(),
            phone: $user->getPhone()->value(),
            role: $user->getRole()->value,
        );
    }

    /** @return array{id: int|null, login: string, phone: string, role: string} */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'login' => $this->login,
            'phone' => $this->phone,
            'role' => $this->role,
        ];
    }
}
