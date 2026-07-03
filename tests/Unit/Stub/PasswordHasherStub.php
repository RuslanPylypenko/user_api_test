<?php

namespace App\Tests\Unit\Stub;

use LogicException;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

final class PasswordHasherStub implements PasswordHasherInterface
{
    public const SECRET1_HASH = '$argon2i$v=19$m=65536,t=4,p=1$dlMvTGtEL1lQbGwuUVhyNw$J+rnb0l4Fwk0lTprGo27nJ90d5BiMy0LW11kzQg79nk';
    public const NEW_PASSWORD_HASH = '$argon2i$v=19$m=65536,t=4,p=1$QndPYTdsLzZKZVN1dFVadQ$ZpOeBW7TEyGwMfIRqVkjVpfY2n30SykeDFhQvZS1JZE';

    public function hash(string $plainPassword): string
    {
        return match ($plainPassword) {
            'secret1' => self::SECRET1_HASH,
            'new-password' => self::NEW_PASSWORD_HASH,
            default => throw new LogicException(sprintf('Unknown test password "%s".', $plainPassword)),
        };
    }

    public function verify(string $hashedPassword, string $plainPassword): bool
    {
        return match ($plainPassword) {
            'secret1' => self::SECRET1_HASH === $hashedPassword,
            'new-password' => self::NEW_PASSWORD_HASH === $hashedPassword,
            default => false,
        };
    }

    public function needsRehash(string $hashedPassword): bool
    {
        return false;
    }
}
