<?php

namespace App\Enums;

/**
 * The two access levels available in TeamBoard.
 */
enum UserRole: string
{
    case Administrator = 'administrator';
    case Employee = 'employee';

    public function label(): string
    {
        return match ($this) {
            self::Administrator => 'Administrator',
            self::Employee => 'Employee',
        };
    }
}
