<?php

namespace App\Http\Request\Auth;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class LoginRequest
{
    public function __construct(
        #[Assert\NotNull(message: 'Field "login" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "login" must be a string.')]
        public mixed $login = null,
        #[Assert\NotNull(message: 'Field "password" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "password" must be a string.')]
        public mixed $password = null,
    ) {
    }

    public function login(): string
    {
        return (string) $this->login;
    }

    public function password(): string
    {
        return (string) $this->password;
    }
}
