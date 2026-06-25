<?php

namespace App\Enums;

enum FarmerStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case REJECT = 'reject';
}
