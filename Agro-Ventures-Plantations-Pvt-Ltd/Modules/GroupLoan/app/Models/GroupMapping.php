<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\app\Models\Customer;

class GroupMapping extends Model
{
    use UserActivityLogger, HasFactory,BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'group_id',
        'customer_id',
        'guarantor_1_id',
        'guarantor_2_id',
        'guarantor_3_id',
        'guarantor_4_id',
        'status',
        'facility_code',
        'joining_date',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at'
    ];

    protected $table = 'group_mappings';

    public function group()
    {
        return $this->hasOne(GroupMappingGroup::class, 'id', 'group_id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'customer_id');
    }

    public function guarantor1()
    {
        return $this->hasOne(Customer::class, 'id', 'guarantor_1_id');
    }

    public function guarantor2()
    {
        return $this->hasOne(Customer::class, 'id', 'guarantor_2_id');
    }

    public function guarantor3()
    {
        return $this->hasOne(Customer::class, 'id', 'guarantor_3_id');
    }

    public function guarantor4()
    {
        return $this->hasOne(Customer::class, 'id', 'guarantor_4_id');
    }
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function facility()
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_code', 'facility_code');
    }
    
}
