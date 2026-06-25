<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\HolidayCalenderFactory;

class HolidayCalender extends Model
{
    use UserActivityLogger, HasFactory,softDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'holiday_date',
        'type',
        'all_branch_and_product',
        'product',
        'branch_id'
    ];


    public function branch_data(){
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
//
//    protected static function newFactory(): HolidayCalenderFactory
//    {
//        //return HolidayCalenderFactory::new();
//    }
}
