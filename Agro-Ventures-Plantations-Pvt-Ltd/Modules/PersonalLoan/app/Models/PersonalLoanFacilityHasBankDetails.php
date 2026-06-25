<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankBranch;
use Modules\PersonalLoan\Database\factories\PersonalLoanFacilityHasBankDetailsFactory;

class PersonalLoanFacilityHasBankDetails extends Model
{
    use UserActivityLogger, HasFactory;

    protected $fillable = [
        'customer_id',
        'facility_id',
        'bank_id',
        'branch_id',
        'bank_account_no',
    ];
    protected $table = 'personal_loan_facility_has_bank_details';

    public function bank()
    {
        return $this->hasOne(Bank::class, 'id', 'bank_id');
    }

    public function branch()
    {
        return $this->hasOne(BankBranch::class, 'id', 'branch_id');
    }
}
