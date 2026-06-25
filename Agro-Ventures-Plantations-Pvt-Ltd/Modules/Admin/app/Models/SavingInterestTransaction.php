<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\SavingInterestTransactionFactory;

class SavingInterestTransaction extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
       'customer_id',
       'facility_id',
        'date',
        'interest_amount',
        'current_balance',
    ];

    protected $table = 'saving_interest_transactions';
}
