<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceBankTransferFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\BankBranch;
use Modules\Finance\app\Traits\Auditable;

class FinanceBankTransfer extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        'from_bank_id',
        'from_bank_account_id',
        'to_bank_id',
        'to_bank_account_id',
        'bank_branch_id',
        'amount',
        'description',
        'reference',
        'ref_no',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'deleted_by',
    ];

    public function from_bank()
    {
        return $this->belongsTo(Bank::class, 'from_bank_id');
    }

    public function to_bank()
    {
        return $this->belongsTo(Bank::class, 'to_bank_id');
    }

    public function from_bank_account()
    {
        return $this->belongsTo(BankAccount::class, 'from_bank_account_id');
    }

    public function to_bank_account()
    {
        return $this->belongsTo(BankAccount::class, 'to_bank_account_id');
    }

    public function bank_branch()
    {
        return $this->belongsTo(BankBranch::class, 'bank_branch_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
