<?php

namespace App\Enums;

enum VehicleTypeStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
