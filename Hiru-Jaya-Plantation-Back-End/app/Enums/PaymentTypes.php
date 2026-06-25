<?php

namespace App\Enums;

enum PaymentTypes: string
{
    case FULL_PAYMENT = 'full_payment';
    case INSTALLMENT_PLAN = 'installment_plan';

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
