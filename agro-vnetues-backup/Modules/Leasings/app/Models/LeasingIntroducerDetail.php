<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Titles;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\Database\factories\LeasingIntroducerDetailFactory;

class LeasingIntroducerDetail extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code_id',
        'customer_id',
        'title_id',
        'name',
        'dob',
        'nic',
        'address',
        'mobile_phone',
        'land_phone',
        'remark',
        'created_by',
        'updated_by',
        'updated_by',
    ];

    protected $table = 'leasing_introducer_details';

    public function created_by_user()
    {
        return $this->belongsTo(User::class, 'created_by',);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id',);
    }

    public function facility()
    {
        return $this->belongsTo(LeasingLoanCode::class, 'facility_code_id',);
    }

    public function title()
    {
        return $this->hasOne(Titles::class,'id','title_id');
    }
}
