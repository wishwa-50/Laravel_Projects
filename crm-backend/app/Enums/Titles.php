<?php

namespace App\Enums;

enum Titles: string
{
    case Mr = 'Mr.';
    case Mrs = 'Mrs.';
    case Ms = 'Ms.';
    case Miss = 'Miss.';
    case Dr = 'Dr.';
    case Rev = 'Rev.';
    case Sir = 'Sir';

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function options(): array
    {
        return array_map(fn($case) => [
            'key'   => $case->name,
            'value' => $case->value
        ], self::cases());
    }
}
