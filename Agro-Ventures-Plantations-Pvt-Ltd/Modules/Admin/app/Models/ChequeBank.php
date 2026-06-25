<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\ChequeBankFactory;

class ChequeBank extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        'cashier_id',
        'cheque_in_hand',
        'cheque_bank',
        'banked_time',
        'ref_no',
        'cash_register_id',
    ];
    protected $table = 'cheque_banks';
}
