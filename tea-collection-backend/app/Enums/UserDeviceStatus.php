<?php

namespace App\Enums;

enum UserDeviceStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}
