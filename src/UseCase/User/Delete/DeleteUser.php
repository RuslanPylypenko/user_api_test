<?php

namespace App\UseCase\User\Delete;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DeleteUser
{
    public function __construct(
        private UserRepository $users,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function execute(DeleteUserInput $input): void
    {
        $user = $this->users->getById($input->userId);

        $this->entityManager->remove($user);
        $this->entityManager->flush();
    }
}
