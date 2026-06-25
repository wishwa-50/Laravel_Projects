<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\ChequeBankHasChequeFactory;

class ChequeBankHasCheque extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cheque_no',
        'cheque_date',
        'amount',
    ];
    protected $table = 'cheque_bank_has_cheques';
}
