<?php

namespace App\Enum;

enum UserRole: string
{
    case Root = 'root';
    case User = 'user';
}
