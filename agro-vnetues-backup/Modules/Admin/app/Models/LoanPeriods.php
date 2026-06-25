<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\LoanPeriodsFactory;

class LoanPeriods extends Model
{
    use UserActivityLogger, HasFactory,softDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'period',
        'type',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $table = 'loan_periods';

    public function visible_products(){
        return $this->hasMany(LoanPeriodHasProducts::class, 'period_id','id');
    }
//    protected static function newFactory(): LoanPeriodsFactory
//    {
//        //return LoanPeriodsFactory::new();
//    }
}
