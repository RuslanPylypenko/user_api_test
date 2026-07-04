<?php

namespace App\Repository;

use App\Entity\User;
use App\Exception\User\UserNotFoundException;
use App\ValueObject\Login;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
final class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function findOneByLogin(Login $login): ?User
    {
        return $this->findOneBy(['login' => $login]);
    }

    public function findOneByApiTokenHash(string $apiTokenHash): ?User
    {
        return $this->findOneBy(['apiTokenHash' => $apiTokenHash]);
    }

    public function getById(int $id): User
    {
        $user = $this->find($id);

        if (!$user instanceof User) {
            throw UserNotFoundException::withId($id);
        }

        return $user;
    }
}
