<?php

namespace App\Enums;

enum VehicleStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case AVAILABLE = 'available';
    case BOOKED = 'booked';
    case MAINTENANCE = 'maintenance';
    case OUT_OF_SERVICE = 'out of service';

}
