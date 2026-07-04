<?php

namespace App\UseCase\User\ChangePassword;

use App\Entity\User;
use App\Exception\User\UserNotFoundException;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

final readonly class ChangeUserPassword
{
    public function __construct(
        private UserRepository $users,
        private EntityManagerInterface $entityManager,
        private PasswordHasherInterface $passwordHasher,
    ) {
    }

    public function execute(ChangeUserPasswordInput $input): User
    {
        $user = $this->findUser($input->userId);

        $user->changePassword(
            $this->passwordHasher,
            $input->currentPassword,
            $input->newPassword,
            $input->confirmation,
        );

        $this->entityManager->flush();

        return $user;
    }

    private function findUser(int $userId): User
    {
        $user = $this->users->find($userId);

        if (!$user instanceof User) {
            throw UserNotFoundException::withId($userId);
        }

        return $user;
    }
}
