<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerLog extends Model
{
    protected $table = 'customer_logs';

    protected $fillable = [
        'customer_id',
        'action_date',
        'type',
        'type_id',
        'description'
    ];

    public static function log($customerId, $type, $typeId, $description)
    {
        return self::create([
            'customer_id' => $customerId,
            'action_date' => now(),
            'type'        => $type,
            'type_id'     => $typeId,
            'description' => $description,
        ]);
    }
}

