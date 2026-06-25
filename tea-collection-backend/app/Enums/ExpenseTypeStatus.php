<?php

namespace App\Enums;

enum ExpenseTypeStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
