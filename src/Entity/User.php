<?php

namespace App\Entity;

use App\Doctrine\Type\LoginType;
use App\Doctrine\Type\PhoneType;
use App\Enum\UserRole;
use App\Repository\UserRepository;
use App\ValueObject\ApiToken;
use App\ValueObject\Login;
use App\ValueObject\Phone;
use App\ValueObject\UserPassword;
use Doctrine\ORM\Mapping as ORM;
use LogicException;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'users')]
#[ORM\UniqueConstraint(name: 'uniq_users_login', columns: ['login'])]
class User implements UserInterface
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

    #[ORM\Column(length: 64, unique: true)]
    private string $apiTokenHash;

    public function __construct(
        string $login,
        string $phone,
        UserPassword $password,
        UserRole $role,
        string $apiTokenHash
    ) {
        $this->login = Login::create($login);
        $this->phone = Phone::create($phone);
        $this->pass = $password->getHash();
        $this->role = $role;
        $this->apiTokenHash = $apiTokenHash;
    }

    public function getId(): int
    {
        if (null === $this->id) {
            throw new LogicException('User id is not initialized.');
        }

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

    /** @return list<string> */
    public function getRoles(): array
    {
        return match ($this->role) {
            UserRole::ROOT => ['ROLE_ROOT'],
            UserRole::USER => ['ROLE_USER'],
        };
    }

    public function getUserIdentifier(): string
    {
        return $this->login->value();
    }

    public function changeRole(UserRole $role): void
    {
        $this->role = $role;
    }

    public function getPasswordHash(): string
    {
        return $this->pass;
    }

    public function getApiTokenHash(): string
    {
        return $this->apiTokenHash;
    }

    public function changeApiToken(ApiToken $apiToken): void
    {
        $this->apiTokenHash = $apiToken->hash();
    }

    public function isRoot(): bool
    {
        return UserRole::ROOT === $this->role;
    }

    public function isSameUser(self $user): bool
    {
        return null !== $this->id && $this->id === $user->id;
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
