<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Villages;

class BusinessLoanRoute extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'route_name',
        'branch',
        'village_from',
        'village_to',
        'created_by',
        'updated_by',
        'deleted_by',
        'fdo_id'
    ];

    protected $table = 'business_loan_routes';

    public function branch()
    {
        return $this->hasOne(Branch::class, 'id', 'branch');
    }

    public function village_from()
    {
        return $this->hasOne(Villages::class, 'id','village_from');
    }
     // for some reason using village from relation doesnt provide village namespace
    // possible suspect is model having attribute and relation with same name
    // therefore another relation to same model with different name has been created
    public function village_from2()
    {
        return $this->hasOne(Villages::class, 'id','village_from');
    }
    public function village_to()
    {
        return $this->hasOne(Villages::class, 'id','village_to');
    }
    // for some reason using village from relation doesnt provide village namespace
    // possible suspect is model having attribute and relation with same name
    // therefore another relation to same model with different name has been created
    public function village_to2()
    {
        return $this->hasOne(Villages::class, 'id','village_to');
    }

    public function fdo()
    {
        return $this->hasOne(User::class, 'id','fdo_id');
    }

    public function active_fdo()
    {
        return $this->hasMany(BusinessLoanFdo::class, 'route_id', 'id');
    }
}
