<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Admin\Database\factories\BankAccountFactory;
use Modules\Finance\app\Models\FinanceChartOfAccount;

class BankAccount extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'bank',
        'bank_branch',
        'account_type',
        'gl_id',
        'branch_id',
        'withdraw_limit',
        'account_name',
        'account_no',
    ];

    protected $table = 'bank_accounts';

    public function acc_bank(){
        return $this->belongsTo(Bank::class, 'bank','id');
    }
    public function bank(){
        return $this->belongsTo(Bank::class, 'bank','id');
    }

    public function bank_for_search(){
        return $this->belongsTo(Bank::class, 'bank','id');
    }


    public function bankBranch(){
        return $this->belongsTo(BankBranch::class, 'bank_branch','id');
    }

    public function gl_account(){
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id','id');
    }

    public function branch(){
        return $this->belongsTo(Branch::class, 'branch_id','id');
    }

    public function visible_product(){
        return $this->hasMany(BankAccountHasProducts::class, 'bank_account_id','id');
    }
//    protected static function newFactory(): BankAccountFactory
//    {
//        //return BankAccountFactory::new();
//    }
    /**
     * Get all of the comments for the BankAccount
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(BankAccountHasProducts::class, 'bank_account_id');
    }
}
