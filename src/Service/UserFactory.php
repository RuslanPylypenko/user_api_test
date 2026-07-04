<?php

namespace App\Service;

use App\Entity\User;
use App\Enum\UserRole;
use App\ValueObject\ApiToken;
use App\ValueObject\UserPassword;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

final readonly class UserFactory
{
    public function __construct(private PasswordHasherInterface $passwordHasher)
    {
    }

    public function create(
        string $login,
        string $phone,
        string $password,
        string $confirmation,
        UserRole $role = UserRole::USER
    ): User {
        return new User(
            $login,
            $phone,
            UserPassword::create($this->passwordHasher, $password, $confirmation),
            $role,
            ApiToken::generate()->hash(),
        );
    }
}
