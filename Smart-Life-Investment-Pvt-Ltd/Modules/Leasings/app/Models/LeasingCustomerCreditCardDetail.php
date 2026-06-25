<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingCustomerCreditCardDetailFactory;

class LeasingCustomerCreditCardDetail extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'leasing_customer_credit_card_details';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'evaluation_id',
        'bank_name',
        'credit_limit',
        'status',
        'monthly_commitment',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

}
