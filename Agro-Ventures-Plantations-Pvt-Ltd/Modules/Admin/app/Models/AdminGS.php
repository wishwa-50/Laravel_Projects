<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\AdminGSFactory;

class AdminGS extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'province_id',
        'district_id',
        'city_id',
        'gnd_name',
        'gnd_code',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
 protected $table = 'admin_g_s';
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

}
