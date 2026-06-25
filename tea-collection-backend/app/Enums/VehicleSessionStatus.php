<?php

namespace App\Enums;

enum VehicleSessionStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';
}
