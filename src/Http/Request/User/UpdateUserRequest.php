<?php

namespace App\Http\Request\User;

use App\Enum\UserRole;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdateUserRequest
{
    public function __construct(
        #[Assert\NotNull(message: 'Field "login" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "login" must be a string.')]
        public mixed $login = null,
        #[Assert\NotNull(message: 'Field "phone" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "phone" must be a string.')]
        public mixed $phone = null,
        #[Assert\NotNull(message: 'Field "role" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "role" must be a string.')]
        #[Assert\Choice(choices: ['root', 'user'], message: 'Field "role" must be one of: root, user.')]
        public mixed $role = null,
    ) {
    }

    public function login(): string
    {
        return (string) $this->login;
    }

    public function phone(): string
    {
        return (string) $this->phone;
    }

    public function role(): UserRole
    {
        return UserRole::from((string) $this->role);
    }
}
