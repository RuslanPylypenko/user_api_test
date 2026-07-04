<?php

namespace App\Tests\Unit\Entity\Builder;

use App\Entity\User;
use App\Enum\UserRole;
use App\Tests\Unit\Stub\PasswordHasherStub;
use App\ValueObject\ApiToken;
use App\ValueObject\UserPassword;

final class UserBuilder
{
    private string $login = 'login123';
    private string $phone = '12345678';
    private string $password = 'secret1';
    private string $confirmation = 'secret1';
    private UserRole $role = UserRole::USER;

    public function withLogin(string $login): self
    {
        $builder = clone $this;
        $builder->login = $login;

        return $builder;
    }

    public function withPhone(string $phone): self
    {
        $builder = clone $this;
        $builder->phone = $phone;

        return $builder;
    }

    public function withPassword(string $password): self
    {
        $builder = clone $this;
        $builder->password = $password;
        $builder->confirmation = $password;

        return $builder;
    }

    public function withConfirmation(string $confirmation): self
    {
        $builder = clone $this;
        $builder->confirmation = $confirmation;

        return $builder;
    }

    public function withRole(UserRole $role): self
    {
        $builder = clone $this;
        $builder->role = $role;

        return $builder;
    }

    public function build(): User
    {
        $hasher = $this->getHasher();

        return new User(
            $this->login,
            $this->phone,
            UserPassword::create($hasher, $this->password, $this->confirmation),
            $this->role,
            ApiToken::create('test-api-token')->hash(),
        );
    }

    public function getHasher(): PasswordHasherStub
    {
        return new PasswordHasherStub();
    }
}
