<?php

namespace App\Enums;

enum DocumentCategory: string
{
    case Policy = 'policy';
    case Form = 'form';
    case Report = 'report';
    case Guide = 'guide';
    case Template = 'template';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Policy => 'Policies',
            self::Form => 'Forms',
            self::Report => 'Reports',
            self::Guide => 'Guides & Manuals',
            self::Template => 'Templates',
            self::Other => 'Other',
        };
    }
}
