<?php

namespace Modules\Customer\app\Models;

use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Customer\Database\factories\CustomerMeberFeeFactory;

class CustomerMeberFee extends Model
{
    use HasFactory,UserActivityLogger;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'amount',
        'cash_register_id'
    ];

    protected $table = 'customer_meber_fees';
}
