<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\BranchFactory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\GroupLoan\app\Models\GroupLoanCenter;

class Branch extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    protected $table = 'branches';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'province_id',
        'district_id',
        'city_id',
        'code',
        'branch_number',
        'name',
        'contact_no',
        'branch_manager_id',
        'latitude',
        'longitude',
        'address',
        'petty_cash_account',
    ];

    public function province(){
        return $this->belongsTo(Province::class,'province_id','id');
    }

    public function district(){
        return $this->belongsTo(District::class,'district_id','id');
    }

    public function city(){
        return $this->belongsTo(Cities::class,'city_id','id');
    }
    public function manager(){
        return $this->hasOne(User::class,'id','branch_manager_id');
    }
    public function centers(){
        return $this->hasMany(GroupLoanCenter::class,'branch_id');
    }

    public function villages(){
        return $this->hasMany(Villages::class,'branch_id');
    }
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function petty_cash()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'petty_cash_account');
    }
//    protected static function newFactory(): BranchFactory
//    {
//        //return BranchFactory::new();
//    }
}
