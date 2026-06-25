<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\Database\factories\LeasingChequeDefineFactory;

class LeasingChequeDefine extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'customer_id',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
    protected $table = 'leasing_cheque_defines';

    public function hasPayees()
    {
        return $this->hasMany(LeasingChequeDefineHasPayee::class, 'cheque_defines_id', 'id');
    }

    public function facility()
    {
        return $this->hasOne(LeasingFacilityDetail::class, 'id', 'facility_id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'customer_id');
    }
}
