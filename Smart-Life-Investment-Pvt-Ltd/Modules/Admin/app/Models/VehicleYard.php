<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\VehicleYardFactory;

class VehicleYard extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',//security officer
        'province_id',
        'district_id',
        'city_id',
        'name',
        'address',
        'mobile_no',
        'vehicle_count',
    ];

    protected $table = 'vehicle_yards';
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }

    public function dsd()
    {
        return $this->belongsTo(Cities::class, 'city_id', 'id');
    }
    public function officer()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
