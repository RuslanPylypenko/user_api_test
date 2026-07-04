<?php

namespace App\ValueObject;

use App\Exception\User\InvalidPasswordException;
use App\Exception\User\PasswordConfirmationDoesNotMatchException;
use App\Exception\User\WrongPasswordException;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

final readonly class UserPassword
{
    private const MIN_LENGTH = 6;
    private const MAX_LENGTH = 8;

    private function __construct(
        private PasswordHasherInterface $hasher,
        private string $hash,
    ) {
    }

    public static function create(
        PasswordHasherInterface $hasher,
        string $value,
        string $confirmation,
    ): self {
        $length = mb_strlen(trim($value));

        if (0 === $length) {
            throw InvalidPasswordException::empty();
        }

        if (self::MIN_LENGTH > $length) {
            throw InvalidPasswordException::tooShort(self::MIN_LENGTH);
        }

        if (self::MAX_LENGTH < $length) {
            throw InvalidPasswordException::tooLong(self::MAX_LENGTH);
        }

        if ($value !== $confirmation) {
            throw new PasswordConfirmationDoesNotMatchException();
        }

        return new self(
            hasher: $hasher,
            hash: $hasher->hash($value),
        );
    }

    public static function fromHash(PasswordHasherInterface $hasher, string $hash): self
    {
        if ('' === trim($hash)) {
            throw InvalidPasswordException::empty();
        }

        return new self($hasher, $hash);
    }

    public function getHash(): string
    {
        return $this->hash;
    }

    /**
     * @throws WrongPasswordException
     */
    public function verify(string $password): void
    {
        if (!$this->hasher->verify($this->hash, $password)) {
            throw new WrongPasswordException();
        }
    }

    /**
     * @throws PasswordConfirmationDoesNotMatchException
     * @throws WrongPasswordException
     */
    public function change(string $currentValue, string $newValue, string $confirmation): self
    {
        $this->verify($currentValue);

        return self::create($this->hasher, $newValue, $confirmation);
    }
}
