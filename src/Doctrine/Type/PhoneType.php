<?php

namespace App\Doctrine\Type;

use App\ValueObject\Phone;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

final class PhoneType extends StringType
{
    public const NAME = 'phone';

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?Phone
    {
        if (null === $value || $value instanceof Phone) {
            return $value;
        }

        return Phone::create((string) $value);
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        if ($value instanceof Phone) {
            return $value->value();
        }

        return Phone::create((string) $value)->value();
    }
}
