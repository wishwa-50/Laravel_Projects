<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingCustomerOtherExpenseFactory;

class LeasingCustomerOtherExpense extends Model
{
    use UserActivityLogger, HasFactory;
    protected $table = 'leasing_customer_other_expenses';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'evaluation_id',
        'description',
        'expenses',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

}
