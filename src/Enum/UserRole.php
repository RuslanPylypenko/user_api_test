<?php

namespace App\Enum;

enum UserRole: string
{
    case ROOT = 'root';
    case USER = 'user';
}
