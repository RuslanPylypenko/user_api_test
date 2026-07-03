<?php

namespace App\Entity;

use App\Doctrine\Type\LoginType;
use App\Doctrine\Type\PhoneType;
use App\Enum\UserRole;
use App\Repository\UserRepository;
use App\ValueObject\Login;
use App\ValueObject\Phone;
use App\ValueObject\UserPassword;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'users')]
#[ORM\UniqueConstraint(name: 'uniq_users_login', columns: ['login'])]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: LoginType::NAME, length: 8, unique: true)]
    private Login $login;

    #[ORM\Column(type: PhoneType::NAME, length: 8)]
    private Phone $phone;

    #[ORM\Column(name: 'pass', length: 96)]
    private string $pass;

    #[ORM\Column(length: 255, enumType: UserRole::class)]
    private UserRole $role;

    public function __construct(
        string $login,
        string $phone,
        UserPassword $password,
        UserRole $role
    ) {
        $this->login = Login::create($login);
        $this->phone = Phone::create($phone);
        $this->pass = $password->getHash();
        $this->role = $role;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): Login
    {
        return $this->login;
    }

    public function changeLogin(Login $login): void
    {
        $this->login = $login;
    }

    public function getPhone(): Phone
    {
        return $this->phone;
    }

    public function changePhone(Phone $phone): void
    {
        $this->phone = $phone;
    }

    public function getRole(): UserRole
    {
        return $this->role;
    }

    public function changeRole(UserRole $role): void
    {
        $this->role = $role;
    }

    public function getPasswordHash(): string
    {
        return $this->pass;
    }

    public function changePassword(
        PasswordHasherInterface $hasher,
        string $currentValue,
        string $newValue,
        string $confirmation
    ): void
    {
        $password = UserPassword::fromHash($hasher, $this->pass)->change($currentValue, $newValue, $confirmation);
        $this->pass = $password->getHash();
    }
}
