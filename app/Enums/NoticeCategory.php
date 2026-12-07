<?php

namespace App\Enums;

enum NoticeCategory: string
{
    case General = 'general';
    case HumanResources = 'human_resources';
    case IT = 'it';
    case Events = 'events';
    case Policy = 'policy';
    case Training = 'training';

    public function label(): string
    {
        return match ($this) {
            self::General => 'General',
            self::HumanResources => 'Human Resources',
            self::IT => 'IT & Systems',
            self::Events => 'Events',
            self::Policy => 'Policy',
            self::Training => 'Training',
        };
    }
}
