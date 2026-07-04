<?php

namespace App\UseCase\User\Update;

use App\Entity\User;
use App\Exception\User\UserAlreadyExistsException;
use App\Repository\UserRepository;
use App\ValueObject\Login;
use App\ValueObject\Phone;
use Doctrine\ORM\EntityManagerInterface;

final readonly class UpdateUser
{
    public function __construct(
        private UserRepository $users,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function execute(UpdateUserInput $input): User
    {
        $user = $this->users->getById($input->userId);
        $login = Login::create($input->login);
        $existingUser = $this->users->findOneByLogin($login);

        if (null !== $existingUser && $existingUser->getId() !== $user->getId()) {
            throw UserAlreadyExistsException::withLogin($login);
        }

        $user->changeLogin($login);
        $user->changePhone(Phone::create($input->phone));
        $user->changeRole($input->role);

        $this->entityManager->flush();

        return $user;
    }
}
