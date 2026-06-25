<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\CitiesFactory;

class Cities extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    protected $table = 'cities';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'province_id',
        'district_id',
        'city_name',
        'city_code'
    ];

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }

    public function villages()
    {
        return $this->hasMany(Villages::class, 'city_id', 'id');
    }
    public function gsd()
    {
        return $this->hasMany(AdminGS::class, 'city_id', 'id');
    }
//    protected static function newFactory(): CitiesFactory
//    {
    //return CitiesFactory::new();
//    }
}
