<?php

namespace App\Command;

use App\Enum\UserRole;
use App\Exception\DomainException;
use App\Exception\User\UserAlreadyExistsException;
use App\Repository\UserRepository;
use App\UseCase\User\Create\CreateUser;
use App\UseCase\User\Create\CreateUserInput;
use App\ValueObject\Login;
use App\ValueObject\Phone;
use App\ValueObject\UserPassword;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

#[AsCommand(
    name: 'app:create-user',
    description: 'Creates a user.',
)]
final class CreateUserCommand extends Command
{
    public function __construct(
        private readonly CreateUser $createUser,
        private readonly UserRepository $users,
        private readonly PasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $login = $this->askLogin($io);
        $phone = $this->askPhone($io);
        $role = UserRole::from($io->choice('Role', [UserRole::USER->value, UserRole::ROOT->value], UserRole::USER->value));
        [$password, $confirmation] = $this->askPassword($io, $input, $output);

        try {
            $result = $this->createUser->execute(new CreateUserInput(
                login: $login,
                phone: $phone,
                password: $password,
                confirmation: $confirmation,
                role: $role,
            ));
        } catch (DomainException $exception) {
            $io->error($exception->getMessage());

            return Command::FAILURE;
        }

        $io->success(sprintf('User "%s" created.', $result->user->getLogin()->value()));

        return Command::SUCCESS;
    }

    private function askLogin(SymfonyStyle $io): string
    {
        while (true) {
            try {
                $login = Login::create((string) $io->ask('Login'));

                if (null !== $this->users->findOneByLogin($login)) {
                    throw UserAlreadyExistsException::withLogin($login);
                }

                return $login->value();
            } catch (DomainException $exception) {
                $io->error($exception->getMessage());
            }
        }
    }

    private function askPhone(SymfonyStyle $io): string
    {
        while (true) {
            try {
                return Phone::create((string) $io->ask('Phone'))->value();
            } catch (DomainException $exception) {
                $io->error($exception->getMessage());
            }
        }
    }

    /** @return array{0: string, 1: string} */
    private function askPassword(SymfonyStyle $io, InputInterface $input, OutputInterface $output): array
    {
        while (true) {
            $password = $this->askHidden($input, $output, 'Password: ');
            $confirmation = $this->askHidden($input, $output, 'Confirm password: ');

            try {
                UserPassword::create($this->passwordHasher, $password, $confirmation);

                return [$password, $confirmation];
            } catch (DomainException $exception) {
                $io->error($exception->getMessage());
            }
        }
    }

    private function askHidden(InputInterface $input, OutputInterface $output, string $question): string
    {
        $question = new Question($question);
        $question->setHidden(true);
        $question->setHiddenFallback(false);

        return (string) $this->getHelper('question')->ask($input, $output, $question);
    }
}
