<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankBranch;
use Modules\Admin\app\Models\Branch;
use Modules\GroupLoan\Database\factories\GroupLoaFacilityHasBankDetailsFactory;

class GroupLoaFacilityHasBankDetails extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'facility_id',
        'bank_id',
        'branch_id',
        'bank_account_no',
    ];
    protected $table = 'group_loa_facility_has_bank_details';

    public function bank()
    {
        return $this->hasOne(Bank::class, 'id', 'bank_id');
    }

    public function branch()
    {
        return $this->hasOne(BankBranch::class, 'id', 'branch_id');
    }
}
