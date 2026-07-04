<?php

namespace App\UseCase\User\ChangePassword;

use App\Entity\User;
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
        $user = $this->users->getById($input->userId);

        $user->changePassword(
            $this->passwordHasher,
            $input->currentPassword,
            $input->newPassword,
            $input->confirmation,
        );

        $this->entityManager->flush();

        return $user;
    }
}
