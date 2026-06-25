<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Admin\Database\factories\BankFactory;
use Modules\Finance\app\Models\FinanceOtherPayment;
use Modules\Finance\app\Models\FinanceSupplierAdvancePayment;
use Modules\Finance\app\Models\FinanceSupplierPayment;

class Bank extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['bank_code','bank_name'];

    protected $table = 'banks';

    public function bank_branches(){
        return $this->hasMany(BankBranch::class, 'bank_id');
    }

    public function bank_accounts(){
        return $this->hasMany(BankAccount::class, 'bank');
    }

//    protected static function newFactory(): BankFactory
//    {
        //return BankFactory::new();
//    }

    public function other_payments(){
        return $this->hasMany(FinanceOtherPayment::class, 'bank_id');
    }

    public function supplier_payments(){
        return $this->hasMany(FinanceSupplierPayment::class, 'bank_id');
    }

    public function advance_payments(){
        return $this->hasMany(FinanceSupplierAdvancePayment::class, 'bank_id');
    }

}
