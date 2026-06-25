<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\GroupLoan\Database\factories\GroupLoanDataSheetFactory;

class GroupLoanDataSheet extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'bank_id',
        'detail_id',
        'badge_no',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $table = 'group_loan_data_sheets';

//    protected static function newFactory(): GroupLoanDataSheetFactory
//    {
//        //return GroupLoanDataSheetFactory::new();
//    }

    public function bank()
    {
        return $this->hasOne(Bank::class, 'id', 'bank_id');
    }

    public function facility()
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }

    public function details()
    {
        return $this->belongsTo(BankAccount::class, 'detail_id');
    }
}
