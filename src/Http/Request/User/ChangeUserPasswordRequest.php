<?php

namespace App\Http\Request\User;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class ChangeUserPasswordRequest
{
    public function __construct(
        #[Assert\NotNull(message: 'Field "currentPassword" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "currentPassword" must be a string.')]
        public mixed $currentPassword = null,
        #[Assert\NotNull(message: 'Field "newPassword" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "newPassword" must be a string.')]
        public mixed $newPassword = null,
        #[Assert\NotNull(message: 'Field "confirmation" is required.')]
        #[Assert\Type(type: 'string', message: 'Field "confirmation" must be a string.')]
        public mixed $confirmation = null,
    ) {
    }

    public function currentPassword(): string
    {
        return (string) $this->currentPassword;
    }

    public function newPassword(): string
    {
        return (string) $this->newPassword;
    }

    public function confirmation(): string
    {
        return (string) $this->confirmation;
    }
}
