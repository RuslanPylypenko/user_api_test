<?php

namespace App\Http\Request\User;

use App\Enum\UserRole;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateUserRequest
{
    public function __construct(
        #[Assert\NotNull(message: 'Field "login" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "login" must be a string.')]
        public mixed $login = null,
        #[Assert\NotNull(message: 'Field "phone" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "phone" must be a string.')]
        public mixed $phone = null,
        #[Assert\NotNull(message: 'Field "password" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "password" must be a string.')]
        public mixed $password = null,
        #[Assert\NotNull(message: 'Field "confirmation" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "confirmation" must be a string.')]
        public mixed $confirmation = null,
        #[Assert\Type(type: 'string', message: 'Field "role" must be a string.')]
        #[Assert\Choice(choices: ['root', 'user'], message: 'Field "role" must be one of: root, user.')]
        public mixed $role = 'user',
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

    public function password(): string
    {
        return (string) $this->password;
    }

    public function confirmation(): string
    {
        return (string) $this->confirmation;
    }

    public function role(): UserRole
    {
        return UserRole::from((string) $this->role);
    }
}
