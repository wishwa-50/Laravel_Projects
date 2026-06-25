<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;

class PersonalLoanDataSheet extends Model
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
    protected $table = 'personal_loan_data_sheets';

    public function bank()
    {
        return $this->hasOne(Bank::class, 'id', 'bank_id');
    }

    public function facility()
    {
        return $this->belongsTo(PersonalLoanFacilityDetails::class, 'facility_id');
    }

    public function details()
    {
        return $this->belongsTo(BankAccount::class, 'detail_id');
    }
}
