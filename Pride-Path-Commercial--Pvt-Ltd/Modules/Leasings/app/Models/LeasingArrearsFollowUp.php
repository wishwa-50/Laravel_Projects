<?php

namespace Modules\Leasings\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User;
use Modules\Leasings\Database\factories\LeasingArrearsFollowUpFactory;

class LeasingArrearsFollowUp extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'reminder_date',
        'comment',
        'recOff_id',
        'created_by',
        'updated_by',
        'next_follw_date',
    ];

    protected $table = 'leasings_arrears_follow_ups';


    public function facility()
    {
        return $this->belongsTo(LeasingFacilityDetail::class,'facility_id','id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'created_by','id');
    }

    public function offzrec(){
        return $this->belongsTo(User::class,'recOff_id', 'id');
    }

    protected static function newFactory(): LeasingArrearsFollowUpFactory
    {
        //return LeasingArrearsFollowUpFactory::new();
    }
}
