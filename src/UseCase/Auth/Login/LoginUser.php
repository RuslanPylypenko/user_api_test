<?php

namespace App\UseCase\Auth\Login;

use App\Exception\User\InvalidCredentialsException;
use App\Exception\User\WrongPasswordException;
use App\Repository\UserRepository;
use App\ValueObject\ApiToken;
use App\ValueObject\Login;
use App\ValueObject\UserPassword;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

final readonly class LoginUser
{
    public function __construct(
        private UserRepository $users,
        private EntityManagerInterface $entityManager,
        private PasswordHasherInterface $passwordHasher,
    ) {
    }

    public function execute(LoginUserInput $input): LoginUserResult
    {
        $user = $this->users->findOneByLogin(Login::create($input->login));

        if (null === $user) {
            throw new InvalidCredentialsException();
        }

        try {
            UserPassword::fromHash($this->passwordHasher, $user->getPasswordHash())->verify($input->password);
        } catch (WrongPasswordException) {
            throw new InvalidCredentialsException();
        }

        $apiToken = ApiToken::generate();
        $user->changeApiToken($apiToken);

        $this->entityManager->flush();

        return new LoginUserResult($user, $apiToken->value());
    }
}
