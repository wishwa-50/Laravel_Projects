<?php

namespace App\Enums;

enum BankAccountType: string
{
    case SAVINGS = 'savings';
    case CURRENT = 'current';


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
