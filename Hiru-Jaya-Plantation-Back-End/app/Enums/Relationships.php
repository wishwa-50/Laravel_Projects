<?php

namespace App\Enums;

enum Relationships: string
{
    case SPOUSE = 'spouse';
    case MOTHER = 'mother';
    case FATHER = 'father';
    case SON = 'son';
    case DAUGHTER = 'daughter';
    case BROTHER = 'brother';
    case SISTER = 'sister';
    case GRANDFATHER = 'grandfather';
    case GRANDMOTHER = 'grandmother';
    case UNCLE = 'uncle';
    case AUNT = 'aunt';
    case COUSIN = 'cousin';
    case NEPHEW = 'nephew';
    case NIECE = 'niece';
    case GUARDIAN = 'guardian';
    case FRIEND = 'friend';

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
