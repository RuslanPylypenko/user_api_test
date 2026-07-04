<?php

namespace App\UseCase\User\Delete;

use App\Entity\User;
use App\Exception\User\UserNotFoundException;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DeleteUser
{
    public function __construct(
        private UserRepository $users,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function execute(int $userId): void
    {
        $user = $this->users->find($userId);

        if (!$user instanceof User) {
            throw UserNotFoundException::withId($userId);
        }

        $this->entityManager->remove($user);
        $this->entityManager->flush();
    }
}
