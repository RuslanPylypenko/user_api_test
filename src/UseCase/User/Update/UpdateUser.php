<?php

namespace App\UseCase\User\Update;

use App\Entity\User;
use App\Exception\User\UserAlreadyExistsException;
use App\Exception\User\UserNotFoundException;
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
        $user = $this->findUser($input->userId);
        $login = Login::create($input->login);
        $existingUser = $this->users->findOneByLogin($login);

        if (null !== $existingUser && $existingUser !== $user) {
            throw UserAlreadyExistsException::withLogin($login);
        }

        $user->changeLogin($login);
        $user->changePhone(Phone::create($input->phone));
        $user->changeRole($input->role);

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
