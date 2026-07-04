<?php

namespace App\UseCase\User\Create;

use App\Entity\User;
use App\Exception\User\UserAlreadyExistsException;
use App\Repository\UserRepository;
use App\ValueObject\ApiToken;
use App\ValueObject\Login;
use App\ValueObject\UserPassword;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

final readonly class CreateUser
{
    public function __construct(
        private UserRepository $users,
        private EntityManagerInterface $entityManager,
        private PasswordHasherInterface $passwordHasher,
    ) {
    }

    public function execute(CreateUserInput $input): CreateUserResult
    {
        $login = Login::create($input->login);

        if (null !== $this->users->findOneByLogin($login)) {
            throw UserAlreadyExistsException::withLogin($login);
        }

        $apiToken = ApiToken::generate();

        $user = new User(
            $input->login,
            $input->phone,
            UserPassword::create($this->passwordHasher, $input->password, $input->confirmation),
            $input->role,
            $apiToken->hash(),
        );

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return new CreateUserResult($user);
    }
}
