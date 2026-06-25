<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\ProvinceFactory;

class Province extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    protected $table = 'provinces';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['province','updated_by','created_by'];

    public function district(){
        return $this->hasMany(District::class,'province_id','id');
    }

//    protected static function newFactory(): ProvinceFactory
//    {
        //return ProvinceFactory::new();
//    }
}
