<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class District extends Model
{
    use UserActivityLogger, HasFactory,SoftDeletes;

    protected $table = 'districts';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['province_id', 'district_name','district_code', 'created_by', 'updated_by', 'deleted_by'];

    public function province(){
        return $this->belongsTo(Province::class,'province_id','id');
    }

    public function cities(){
        return $this->hasMany(Cities::class,'district_id','id');
    }

//    protected static function newFactory()
//    {
        //return DistrictFactory::new();
//    }
}
