<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankBranch;
use Modules\Leasings\Database\factories\LeasingChequeDefineHasPayeeFactory;

class LeasingChequeDefineHasPayee extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cheque_defines_id',
        'payee_name',
        'nic_br_no',
        'bank_id',
        'branch_id',
        'account_number',
        'instruction',
        'payment_amount',
        'total_amount',
        'balance_amount',
    ];

    protected $table = 'leasing_cheque_define_has_payees';
    public function bank()
    {
        return $this->hasOne(Bank::class, 'id', 'bank_id');
    }

    public function branch()
    {
        return $this->hasOne(BankBranch::class, 'id', 'branch_id');
    }
}
