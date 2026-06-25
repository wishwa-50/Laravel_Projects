<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\Database\factories\LeasingCRUpdateFactory;

class LeasingCRUpdate extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id', 'facility_id', 'duplicate_key', 'original_cr', 'created_by', 'updated_by', 'deleted_by'
    ];
    protected $table = 'leasing_c_r_updates';
    public function facility()
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'customer_id');
    }
}
