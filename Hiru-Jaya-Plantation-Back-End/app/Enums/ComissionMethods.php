<?php

namespace App\Enums;

enum ComissionMethods: string
{
    case RATE = 'rate';
    case PERCENTAGE = 'percentage';

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function options(): array
    {
        return array_map(fn($case) => [
            'key' => $case->name,
            'value' => $case->value
        ], self::cases());
    }
}
