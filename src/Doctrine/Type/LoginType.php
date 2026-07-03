<?php

namespace App\Doctrine\Type;

use App\ValueObject\Login;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

final class LoginType extends StringType
{
    public const NAME = 'login';

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?Login
    {
        if (null === $value || $value instanceof Login) {
            return $value;
        }

        return Login::create((string) $value);
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        if ($value instanceof Login) {
            return $value->value();
        }

        return Login::create((string) $value)->value();
    }
}
